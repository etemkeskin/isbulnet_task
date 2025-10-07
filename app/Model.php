<?php

namespace App;

use App\Config\Database;
use App\Config\QueryBuilder;

/**
 * Base Abstract Model Class
 * 
 * This is the base class that all model classes should extend.
 * It provides ORM-like functionality with database operations.
 */
abstract class Model
{
    /**
     * The table associated with the model
     */
    protected $table;

    /**
     * The primary key for the model
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [];

    /**
     * The attributes that should be hidden from arrays/JSON
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast to native types
     */
    protected $casts = [];

    /**
     * Indicates if the model should be timestamped
     */
    public $timestamps = true;

    /**
     * The name of the "created at" column
     */
    const CREATED_AT = 'created_at';

    /**
     * The name of the "updated at" column
     */
    const UPDATED_AT = 'updated_at';

    /**
     * The model's attributes
     */
    protected $attributes = [];

    /**
     * The original attributes when the model was loaded
     */
    protected $original = [];

    /**
     * Indicates if the model exists in the database
     */
    public $exists = false;

    /**
     * The relationships that should be eager loaded
     */
    protected $with = [];

    /**
     * The loaded relationships for the model
     */
    protected $relations = [];

    /**
     * Indicates if relationships should be eager loaded
     */
    protected $eagerLoad = [];

    /**
     * Create a new model instance
     */
    public function __construct($attributes = [])
    {
        $this->fill($attributes);
        $this->syncOriginal();
    }

    /**
     * Get the table name for the model
     */
    public function getTable()
    {
        if (!$this->table) {
            $this->table = $this->getTableNameFromClass();
        }
        return $this->table;
    }

    /**
     * Get table name from class name
     */
    protected function getTableNameFromClass()
    {
        $className = class_basename(static::class);
        return strtolower($className) . 's';
    }

    /**
     * Get the primary key for the model
     */
    public function getKeyName()
    {
        return $this->primaryKey;
    }

    /**
     * Get the value of the model's primary key
     */
    public function getKey()
    {
        return $this->getAttribute($this->getKeyName());
    }

    /**
     * Get a new query builder for the model's table
     */
    public static function query()
    {
        $model = new static();
        $query = new QueryBuilder($model->getTable());
        
        // Apply eager loading if defined
        if (!empty($model->with)) {
            $query->setEagerLoad($model->with);
        }
        
        return $query;
    }

    /**
     * Define a one-to-one relationship
     */
    public function hasOne($related, $foreignKey = null, $localKey = null)
    {
        $foreignKey = $foreignKey ?: $this->getForeignKey();
        $localKey = $localKey ?: $this->getKeyName();

        return new HasOne($related, $this, $foreignKey, $localKey);
    }

    /**
     * Define a one-to-many relationship
     */
    public function hasMany($related, $foreignKey = null, $localKey = null)
    {
        $foreignKey = $foreignKey ?: $this->getForeignKey();
        $localKey = $localKey ?: $this->getKeyName();

        return new HasMany($related, $this, $foreignKey, $localKey);
    }

    /**
     * Define a many-to-one relationship
     */
    public function belongsTo($related, $foreignKey = null, $ownerKey = null, $relation = null)
    {
        if ($relation === null) {
            $relation = $this->guessBelongsToRelation();
        }

        $foreignKey = $foreignKey ?: $this->getForeignKey() . '_' . $this->getKeyName();
        $ownerKey = $ownerKey ?: (new $related)->getKeyName();

        return new BelongsTo($related, $this, $foreignKey, $ownerKey, $relation);
    }

    /**
     * Define a many-to-many relationship
     */
    public function belongsToMany($related, $table = null, $foreignKey = null, $relatedKey = null, $relation = null)
    {
        if ($relation === null) {
            $relation = $this->guessBelongsToManyRelation();
        }

        $foreignKey = $foreignKey ?: $this->getForeignKey();
        $relatedKey = $relatedKey ?: (new $related)->getForeignKey();

        if ($table === null) {
            $table = $this->joiningTable($related);
        }

        return new BelongsToMany($related, $this, $table, $foreignKey, $relatedKey, $relation);
    }

    /**
     * Get the foreign key for the model
     */
    public function getForeignKey()
    {
        return strtolower(class_basename(static::class));
    }

    /**
     * Guess the "belongs to" relationship name
     */
    protected function guessBelongsToRelation()
    {
        $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3)[2];
        return $caller['function'];
    }

    /**
     * Guess the "belongs to many" relationship name
     */
    protected function guessBelongsToManyRelation()
    {
        $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3)[2];
        return $caller['function'];
    }

    /**
     * Get the joining table for a many-to-many relationship
     */
    public function joiningTable($related)
    {
        $models = [
            strtolower(class_basename(static::class)),
            strtolower(class_basename($related))
        ];
        sort($models);
        return implode('_', $models);
    }

    /**
     * Set the relationships that should be eager loaded
     */
    public static function with($relations)
    {
        $instance = new static();
        $instance->with = is_array($relations) ? $relations : func_get_args();
        
        return new static($instance->with);
    }

    /**
     * Load relationships for the model
     */
    public function load($relations)
    {
        $relations = is_array($relations) ? $relations : func_get_args();
        
        foreach ($relations as $relation) {
            $this->loadRelation($relation);
        }
        
        return $this;
    }

    /**
     * Load a single relationship
     */
    protected function loadRelation($relation)
    {
        if (method_exists($this, $relation)) {
            $this->relations[$relation] = $this->$relation();
        }
    }

    /**
     * Get a relationship value
     */
    public function getRelation($key)
    {
        return $this->relations[$key] ?? null;
    }

    /**
     * Set a relationship value
     */
    public function setRelation($key, $value)
    {
        $this->relations[$key] = $value;
        return $this;
    }

    /**
     * Check if a relationship is loaded
     */
    public function relationLoaded($key)
    {
        return array_key_exists($key, $this->relations);
    }

    /**
     * Find a model by its primary key
     */
    public static function find($id)
    {
        $result = static::query()->find($id);
        return $result ? static::newFromBuilder($result) : null;
    }

    /**
     * Find a model by its primary key or throw an exception
     */
    public static function findOrFail($id)
    {
        $model = static::find($id);
        if (!$model) {
            throw new \Exception("Model not found with ID: {$id}");
        }
        return $model;
    }

    /**
     * Find a model by its primary key or return a new model instance
     */
    public static function findOrNew($id)
    {
        $model = static::find($id);
        return $model ?: new static();
    }

    /**
     * Create a new model instance
     */
    public static function create($data)
    {
        $instance = new static();
        return $instance->saveModel($data);
    }

    /**
     * Create a new model instance without saving
     */
    public static function make($data)
    {
        return new static($data);
    }

    /**
     * Update a model by its primary key
     */
    public static function update($id, $data)
    {
        $model = static::findOrFail($id);
        return $model->updateModel($data);
    }

    /**
     * Delete a model by its primary key
     */
    public static function deleteById($id)
    {
        $model = static::findOrFail($id);
        return $model->delete();
    }

    /**
     * Get all models
     */
    public static function all()
    {
        $query = static::query();
        $results = $query->get();
        $models = static::hydrate($results);
        return $query->loadRelations($models);
    }

    /**
     * Get the first model
     */
    public static function first()
    {
        $query = static::query();
        $result = $query->first();
        $model = $result ? static::newFromBuilder($result) : null;
        return $model ? $query->loadRelations([$model])[0] : null;
    }

    /**
     * Get the first model or fail
     */
    public static function firstOrFail()
    {
        $model = static::first();
        if (!$model) {
            throw new \Exception("No model found");
        }
        return $model;
    }

    /**
     * Fill the model with an array of attributes
     */
    public function fill($attributes)
    {
        foreach ($attributes as $key => $value) {
            if ($this->isFillable($key)) {
                $this->setAttribute($key, $value);
            }
        }
        return $this;
    }

    /**
     * Determine if the given attribute may be mass assigned
     */
    public function isFillable($key)
    {
        if (empty($this->fillable)) {
            return true;
        }
        return in_array($key, $this->fillable);
    }

    /**
     * Save the model to the database
     */
    public function save()
    {
        if ($this->exists) {
            return $this->updateModel($this->getDirty());
        } else {
            return $this->saveModel($this->attributes);
        }
    }

    /**
     * Save a new model instance
     */
    protected function saveModel($data)
    {
        // Add timestamps if enabled
        if ($this->timestamps) {
            $data[static::CREATED_AT] = $data[static::UPDATED_AT] = date('Y-m-d H:i:s');
        }

        $id = static::query()->create($data);
        
        if ($id) {
            $this->attributes[$this->getKeyName()] = $id;
            $this->exists = true;
            $this->syncOriginal();
            return $this;
        }
        
        return false;
    }

    /**
     * Update the model in the database
     */
    protected function updateModel($data)
    {
        if (empty($data)) {
            return true;
        }

        // Add updated timestamp if enabled
        if ($this->timestamps) {
            $data[static::UPDATED_AT] = date('Y-m-d H:i:s');
        }

        $id = $this->getKey();
        $updated = static::query()->update($data, $id);
        
        if ($updated) {
            $this->fill($data);
            $this->syncOriginal();
            return true;
        }
        
        return false;
    }

    /**
     * Delete the model from the database
     */
    public function delete()
    {
        if (!$this->exists) {
            return false;
        }

        $id = $this->getKey();
        $deleted = static::query()->delete($id);
        
        if ($deleted) {
            $this->exists = false;
            return true;
        }
        
        return false;
    }

    /**
     * Get the attributes that have been changed
     */
    public function getDirty()
    {
        $dirty = [];
        foreach ($this->attributes as $key => $value) {
            if (!array_key_exists($key, $this->original) || $this->original[$key] !== $value) {
                $dirty[$key] = $value;
            }
        }
        return $dirty;
    }

    /**
     * Sync the original attributes with the current attributes
     */
    public function syncOriginal()
    {
        $this->original = $this->attributes;
        return $this;
    }

    /**
     * Create a new model instance from database result
     */
    public static function newFromBuilder($attributes)
    {
        $model = new static();
        $model->fill($attributes);
        $model->exists = true;
        $model->syncOriginal();
        return $model;
    }

    /**
     * Create a collection of models from an array
     */
    public static function hydrate($items)
    {
        $collection = [];
        foreach ($items as $item) {
            $collection[] = static::newFromBuilder($item);
        }
        return $collection;
    }

    /**
     * Get an attribute value
     */
    public function getAttribute($key)
    {
        if (array_key_exists($key, $this->attributes)) {
            $value = $this->attributes[$key];
            
            // Apply casts if defined
            if (isset($this->casts[$key])) {
                return $this->castAttribute($key, $value);
            }
            
            return $value;
        }
        
        return null;
    }

    /**
     * Set an attribute value
     */
    public function setAttribute($key, $value)
    {
        $this->attributes[$key] = $value;
        return $this;
    }

    /**
     * Cast an attribute to a native PHP type
     */
    protected function castAttribute($key, $value)
    {
        $castType = $this->casts[$key];
        
        switch ($castType) {
            case 'int':
            case 'integer':
                return (int) $value;
            case 'float':
            case 'double':
                return (float) $value;
            case 'bool':
            case 'boolean':
                return (bool) $value;
            case 'string':
                return (string) $value;
            case 'array':
                return json_decode($value, true);
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    /**
     * Magic method to get attributes
     */
    public function __get($key)
    {
        return $this->getAttribute($key);
    }

    /**
     * Magic method to set attributes
     */
    public function __set($key, $value)
    {
        $this->setAttribute($key, $value);
    }

    /**
     * Magic method to check if attribute exists
     */
    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Magic method to unset attribute
     */
    public function __unset($key)
    {
        unset($this->attributes[$key]);
    }

    /**
     * Convert the model to an array
     */
    public function toArray()
    {
        $array = $this->attributes;
        
        // Remove hidden attributes
        foreach ($this->hidden as $key) {
            unset($array[$key]);
        }
        
        return $array;
    }

    /**
     * Convert the model to JSON
     */
    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }

    /**
     * Magic method to handle static calls for query building
     */
    public static function __callStatic($method, $arguments)
    {
        $query = static::query();
        
        if (method_exists($query, $method)) {
            $result = call_user_func_array([$query, $method], $arguments);
            
            // If the method returns a QueryBuilder, return it
            if ($result instanceof QueryBuilder) {
                return $result;
            }
            
            // If the method returns data, hydrate it and load relations
            if (is_array($result)) {
                if (isset($result[0])) {
                    $models = static::hydrate($result);
                    return $query->loadRelations($models);
                } else {
                    $model = static::newFromBuilder($result);
                    return $model ? $query->loadRelations([$model])[0] : null;
                }
            }
            
            return $result;
        }
        
        throw new \Exception("Method {$method} not found on " . static::class);
    }

    /**
     * Get class basename helper
     */
    protected static function class_basename($class)
    {
        $class = is_object($class) ? get_class($class) : $class;
        return basename(str_replace('\\', '/', $class));
    }

    /**
     * String representation of the model
     */
    public function __toString()
    {
        return $this->toJson();
    }
}
