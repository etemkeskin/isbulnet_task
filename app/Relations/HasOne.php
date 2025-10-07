<?php

namespace App\Relations;

use App\Config\QueryBuilder;

class HasOne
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
     * Get the query builder for the related model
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
     * Get the related model
     */
    public function get()
    {
        $result = $this->getQuery()->first();
        return $result ? $this->related::newFromBuilder($result) : null;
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
     * Update the related model
     */
    public function update($attributes)
    {
        return $this->getQuery()->update($attributes);
    }

    /**
     * Delete the related model
     */
    public function delete()
    {
        return $this->getQuery()->delete();
    }
}
