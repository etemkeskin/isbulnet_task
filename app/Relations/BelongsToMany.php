<?php

namespace App\Relations;

use App\Config\QueryBuilder;

class BelongsToMany
{
    protected $related;
    protected $parent;
    protected $table;
    protected $foreignKey;
    protected $relatedKey;
    protected $relation;

    public function __construct($related, $parent, $table, $foreignKey, $relatedKey, $relation)
    {
        $this->related = $related;
        $this->parent = $parent;
        $this->table = $table;
        $this->foreignKey = $foreignKey;
        $this->relatedKey = $relatedKey;
        $this->relation = $relation;
    }

    /**
     * Get the query builder for the related models
     */
    public function getQuery()
    {
        $relatedInstance = new $this->related();
        $relatedTable = $relatedInstance->getTable();
        
        $query = new QueryBuilder($relatedTable);
        $query->join($this->table, $relatedTable . '.' . $this->relatedKey, $this->table . '.' . $this->relatedKey);
        
        $parentValue = $this->parent->getAttribute($this->parent->getKeyName());
        if ($parentValue !== null) {
            $query->where($this->table . '.' . $this->foreignKey, $parentValue);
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
     * Attach a model to the relationship
     */
    public function attach($id)
    {
        $relatedIds = is_array($id) ? $id : [$id];
        $parentId = $this->parent->getAttribute($this->parent->getKeyName());
        
        $db = \App\Config\Database::getInstance();
        $inserted = 0;
        
        foreach ($relatedIds as $relatedId) {
            try {
                $db->execute(
                    "INSERT INTO {$this->table} ({$this->foreignKey}, {$this->relatedKey}) VALUES (?, ?)",
                    [$parentId, $relatedId]
                );
                $inserted++;
            } catch (\Exception $e) {
                // Skip duplicates or handle as needed
            }
        }
        
        return $inserted;
    }

    /**
     * Detach a model from the relationship
     */
    public function detach($id = null)
    {
        $parentId = $this->parent->getAttribute($this->parent->getKeyName());
        $db = \App\Config\Database::getInstance();
        
        if ($id === null) {
            // Detach all
            $stmt = $db->execute(
                "DELETE FROM {$this->table} WHERE {$this->foreignKey} = ?",
                [$parentId]
            );
        } else {
            $relatedIds = is_array($id) ? $id : [$id];
            $placeholders = str_repeat('?,', count($relatedIds) - 1) . '?';
            $params = array_merge([$parentId], $relatedIds);
            
            $stmt = $db->execute(
                "DELETE FROM {$this->table} WHERE {$this->foreignKey} = ? AND {$this->relatedKey} IN ({$placeholders})",
                $params
            );
        }
        
        return $stmt ? $stmt->rowCount() : 0;
    }

    /**
     * Sync the relationship with the given IDs
     */
    public function sync($ids)
    {
        $this->detach();
        return $this->attach($ids);
    }

    /**
     * Toggle the attachment of a model
     */
    public function toggle($id)
    {
        $relatedIds = is_array($id) ? $id : [$id];
        $attached = [];
        $detached = [];
        
        foreach ($relatedIds as $relatedId) {
            if ($this->has($relatedId)) {
                $this->detach($relatedId);
                $detached[] = $relatedId;
            } else {
                $this->attach($relatedId);
                $attached[] = $relatedId;
            }
        }
        
        return ['attached' => $attached, 'detached' => $detached];
    }

    /**
     * Check if a model is attached
     */
    public function has($id)
    {
        $parentId = $this->parent->getAttribute($this->parent->getKeyName());
        $relatedIds = is_array($id) ? $id : [$id];
        
        $db = \App\Config\Database::getInstance();
        $placeholders = str_repeat('?,', count($relatedIds) - 1) . '?';
        $params = array_merge([$parentId], $relatedIds);
        
        $result = $db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE {$this->foreignKey} = ? AND {$this->relatedKey} IN ({$placeholders})",
            $params
        );
        
        return $result['count'] > 0;
    }

    /**
     * Count the related models
     */
    public function count()
    {
        return $this->getQuery()->count();
    }
}
