<?php

namespace App\Relations;

use App\Config\QueryBuilder;

class BelongsTo
{
    protected $related;
    protected $parent;
    protected $foreignKey;
    protected $ownerKey;
    protected $relation;

    public function __construct($related, $parent, $foreignKey, $ownerKey, $relation)
    {
        $this->related = $related;
        $this->parent = $parent;
        $this->foreignKey = $foreignKey;
        $this->ownerKey = $ownerKey;
        $this->relation = $relation;
    }

    /**
     * Get the query builder for the related model
     */
    public function getQuery()
    {
        $relatedInstance = new $this->related();
        $query = new QueryBuilder($relatedInstance->getTable());
        
        $foreignValue = $this->parent->getAttribute($this->foreignKey);
        if ($foreignValue !== null) {
            $query->where($this->ownerKey, $foreignValue);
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
     * Associate a model with this relationship
     */
    public function associate($model)
    {
        $ownerKey = $model instanceof $this->related ? $model->getAttribute($this->ownerKey) : $model;
        $this->parent->setAttribute($this->foreignKey, $ownerKey);
        $this->parent->setRelation($this->relation, $model);
        return $this->parent;
    }

    /**
     * Dissociate the related model
     */
    public function dissociate()
    {
        $this->parent->setAttribute($this->foreignKey, null);
        $this->parent->setRelation($this->relation, null);
        return $this->parent;
    }
}
