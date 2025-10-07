<?php

namespace App\Relations;

use App\Config\QueryBuilder;

class HasMany
{
    protected $related;
    protected $parent;
    protected $foreignKey;
    protected $localKey;

    public function __construct($related, $parent, $foreignKey, $localKey)
    {
        $this->related = $related;
        $this->parent = $parent;
        $this->foreignKey = $foreignKey;
        $this->localKey = $localKey;
    }

    /**
     * Get the query builder for the related models
     */
    public function getQuery()
    {
        $relatedInstance = new $this->related();
        $query = new QueryBuilder($relatedInstance->getTable());
        
        $localValue = $this->parent->getAttribute($this->localKey);
        if ($localValue !== null) {
            $query->where($this->foreignKey, $localValue);
        }
        
        return $query;
    }

    /**
     * Get the related models
     */
    public function get()
    {
        $results = $this->getQuery()->get();
        return $this->related::hydrate($results);
    }

    /**
     * Create a new instance of the related model
     */
    public function create($attributes)
    {
        $attributes[$this->foreignKey] = $this->parent->getAttribute($this->localKey);
        return $this->related::create($attributes);
    }

    /**
     * Update the related models
     */
    public function update($attributes)
    {
        return $this->getQuery()->update($attributes);
    }

    /**
     * Delete the related models
     */
    public function delete()
    {
        return $this->getQuery()->delete();
    }

    /**
     * Count the related models
     */
    public function count()
    {
        return $this->getQuery()->count();
    }

    /**
     * Check if there are any related models
     */
    public function exists()
    {
        return $this->count() > 0;
    }

    /**
     * Get the first related model
     */
    public function first()
    {
        $result = $this->getQuery()->first();
        return $result ? $this->related::newFromBuilder($result) : null;
    }

    /**
     * Get the last related model
     */
    public function last()
    {
        $result = $this->getQuery()->orderBy($this->related::CREATED_AT, 'DESC')->first();
        return $result ? $this->related::newFromBuilder($result) : null;
    }
}
