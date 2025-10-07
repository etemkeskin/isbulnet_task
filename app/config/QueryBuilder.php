<?php

namespace App\Config;

class QueryBuilder
{
    private $db;
    private $table;
    private $select = '*';
    private $where = [];
    private $whereValues = [];
    private $orderBy = [];
    private $limit = null;
    private $offset = null;
    private $joins = [];
    private $groupBy = [];
    private $having = [];
    private $havingValues = [];
    private $eagerLoad = [];

    public function __construct($table = null)
    {
        $this->db = Database::getInstance();
        $this->table = $table;
    }

    /**
     * Set the table name
     */
    public function table($table)
    {
        $this->table = $table;
        return $this;
    }

    /**
     * Set columns to select
     */
    public function select($columns = '*')
    {
        if (is_array($columns)) {
            $this->select = implode(', ', $columns);
        } else {
            $this->select = $columns;
        }
        return $this;
    }

    /**
     * Add WHERE condition
     */
    public function where($column, $operator = '=', $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->where[] = "{$column} {$operator} ?";
        $this->whereValues[] = $value;
        return $this;
    }

    /**
     * Add WHERE IN condition
     */
    public function whereIn($column, $values)
    {
        $placeholders = str_repeat('?,', count($values) - 1) . '?';
        $this->where[] = "{$column} IN ({$placeholders})";
        $this->whereValues = array_merge($this->whereValues, $values);
        return $this;
    }

    /**
     * Add WHERE NOT IN condition
     */
    public function whereNotIn($column, $values)
    {
        $placeholders = str_repeat('?,', count($values) - 1) . '?';
        $this->where[] = "{$column} NOT IN ({$placeholders})";
        $this->whereValues = array_merge($this->whereValues, $values);
        return $this;
    }

    /**
     * Add WHERE BETWEEN condition
     */
    public function whereBetween($column, $value1, $value2)
    {
        $this->where[] = "{$column} BETWEEN ? AND ?";
        $this->whereValues[] = $value1;
        $this->whereValues[] = $value2;
        return $this;
    }

    /**
     * Add WHERE NULL condition
     */
    public function whereNull($column)
    {
        $this->where[] = "{$column} IS NULL";
        return $this;
    }

    /**
     * Add WHERE NOT NULL condition
     */
    public function whereNotNull($column)
    {
        $this->where[] = "{$column} IS NOT NULL";
        return $this;
    }

    /**
     * Add OR WHERE condition
     */
    public function orWhere($column, $operator = '=', $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->where[] = "OR {$column} {$operator} ?";
        $this->whereValues[] = $value;
        return $this;
    }

    /**
     * Add JOIN clause
     */
    public function join($table, $first, $operator = '=', $second = null, $type = 'INNER')
    {
        if (func_num_args() === 3) {
            $second = $operator;
            $operator = '=';
        }

        $this->joins[] = "{$type} JOIN {$table} ON {$first} {$operator} {$second}";
        return $this;
    }

    /**
     * Add LEFT JOIN clause
     */
    public function leftJoin($table, $first, $operator = '=', $second = null)
    {
        return $this->join($table, $first, $operator, $second, 'LEFT');
    }

    /**
     * Add RIGHT JOIN clause
     */
    public function rightJoin($table, $first, $operator = '=', $second = null)
    {
        return $this->join($table, $first, $operator, $second, 'RIGHT');
    }

    /**
     * Add ORDER BY clause
     */
    public function orderBy($column, $direction = 'ASC')
    {
        $this->orderBy[] = "{$column} {$direction}";
        return $this;
    }

    /**
     * Add GROUP BY clause
     */
    public function groupBy($columns)
    {
        if (is_array($columns)) {
            $this->groupBy = array_merge($this->groupBy, $columns);
        } else {
            $this->groupBy[] = $columns;
        }
        return $this;
    }

    /**
     * Add HAVING clause
     */
    public function having($column, $operator = '=', $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->having[] = "{$column} {$operator} ?";
        $this->havingValues[] = $value;
        return $this;
    }

    /**
     * Add LIMIT clause
     */
    public function limit($limit, $offset = null)
    {
        $this->limit = $limit;
        if ($offset !== null) {
            $this->offset = $offset;
        }
        return $this;
    }

    /**
     * Add OFFSET clause
     */
    public function offset($offset)
    {
        $this->offset = $offset;
        return $this;
    }

    /**
     * Execute SELECT query and return all results
     */
    public function get()
    {
        $sql = $this->buildSelectQuery();
        return $this->db->fetchAll($sql, $this->whereValues);
    }

    /**
     * Execute SELECT query and return first result
     */
    public function first()
    {
        $sql = $this->buildSelectQuery();
        return $this->db->fetchOne($sql, $this->whereValues);
    }

    /**
     * Find record by ID
     */
    public function find($id)
    {
        return $this->where('id', $id)->first();
    }

    /**
     * Count records
     */
    public function count()
    {
        $sql = $this->buildCountQuery();
        $result = $this->db->fetchOne($sql, $this->whereValues);
        return $result['count'] ?? 0;
    }

    /**
     * Insert new record
     */
    public function create($data)
    {
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = str_repeat('?,', count($values) - 1) . '?';

        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") VALUES ({$placeholders})";
        
        $stmt = $this->db->execute($sql, $values);
        return $stmt ? $this->db->lastInsertId() : false;
    }

    /**
     * Update records
     */
    public function update($data, $id = null)
    {
        $setParts = [];
        $values = [];

        foreach ($data as $column => $value) {
            $setParts[] = "{$column} = ?";
            $values[] = $value;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts);

        if ($id !== null) {
            $sql .= " WHERE id = ?";
            $values[] = $id;
        } elseif (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
            $values = array_merge($values, $this->whereValues);
        }

        $stmt = $this->db->execute($sql, $values);
        return $stmt ? $stmt->rowCount() : false;
    }

    /**
     * Delete records
     */
    public function delete($id = null)
    {
        $sql = "DELETE FROM {$this->table}";

        if ($id !== null) {
            $sql .= " WHERE id = ?";
            $values = [$id];
        } elseif (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
            $values = $this->whereValues;
        } else {
            throw new \Exception("Cannot delete without WHERE condition or ID");
        }

        $stmt = $this->db->execute($sql, $values);
        return $stmt ? $stmt->rowCount() : false;
    }

    /**
     * Build SELECT query
     */
    private function buildSelectQuery()
    {
        $sql = "SELECT {$this->select} FROM {$this->table}";

        if (!empty($this->joins)) {
            $sql .= ' ' . implode(' ', $this->joins);
        }

        if (!empty($this->where)) {
            $sql .= ' WHERE ' . implode(' ', $this->where);
        }

        if (!empty($this->groupBy)) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }

        if (!empty($this->having)) {
            $sql .= ' HAVING ' . implode(' AND ', $this->having);
            $this->whereValues = array_merge($this->whereValues, $this->havingValues);
        }

        if (!empty($this->orderBy)) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderBy);
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
            if ($this->offset !== null) {
                $sql .= " OFFSET {$this->offset}";
            }
        }

        return $sql;
    }

    /**
     * Build COUNT query
     */
    private function buildCountQuery()
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";

        if (!empty($this->joins)) {
            $sql .= ' ' . implode(' ', $this->joins);
        }

        if (!empty($this->where)) {
            $sql .= ' WHERE ' . implode(' ', $this->where);
        }

        if (!empty($this->groupBy)) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }

        if (!empty($this->having)) {
            $sql .= ' HAVING ' . implode(' AND ', $this->having);
            $this->whereValues = array_merge($this->whereValues, $this->havingValues);
        }

        return $sql;
    }

    /**
     * Reset the query builder
     */
    public function reset()
    {
        $this->select = '*';
        $this->where = [];
        $this->whereValues = [];
        $this->orderBy = [];
        $this->limit = null;
        $this->offset = null;
        $this->joins = [];
        $this->groupBy = [];
        $this->having = [];
        $this->havingValues = [];
        return $this;
    }

    /**
     * Set eager loading relationships
     */
    public function setEagerLoad($relations)
    {
        $this->eagerLoad = $relations;
        return $this;
    }

    /**
     * Load relationships for the given models
     */
    public function loadRelations($models)
    {
        if (empty($this->eagerLoad) || empty($models)) {
            return $models;
        }

        foreach ($this->eagerLoad as $relation) {
            $this->loadRelation($models, $relation);
        }

        return $models;
    }

    /**
     * Load a specific relationship for models
     */
    protected function loadRelation($models, $relation)
    {
        $modelClass = $this->getModelClass();
        $model = new $modelClass();
        
        if (!method_exists($model, $relation)) {
            return;
        }

        $relationInstance = $model->$relation();
        $relationType = get_class($relationInstance);

        switch ($relationType) {
            case 'App\Relations\BelongsTo':
                $this->loadBelongsTo($models, $relationInstance, $relation);
                break;
            case 'App\Relations\HasOne':
                $this->loadHasOne($models, $relationInstance, $relation);
                break;
            case 'App\Relations\HasMany':
                $this->loadHasMany($models, $relationInstance, $relation);
                break;
            case 'App\Relations\BelongsToMany':
                $this->loadBelongsToMany($models, $relationInstance, $relation);
                break;
        }
    }

    /**
     * Load belongsTo relationships
     */
    protected function loadBelongsTo($models, $relation, $relationName)
    {
        $foreignKey = $relation->foreignKey;
        $ownerKey = $relation->ownerKey;
        $relatedClass = $relation->related;

        // Get all foreign key values
        $foreignKeys = [];
        foreach ($models as $model) {
            if ($model->$foreignKey) {
                $foreignKeys[] = $model->$foreignKey;
            }
        }

        if (empty($foreignKeys)) {
            return;
        }

        // Load related models
        $relatedModels = $relatedClass::whereIn($ownerKey, $foreignKeys)->get();
        
        // Create lookup array
        $lookup = [];
        foreach ($relatedModels as $relatedModel) {
            $lookup[$relatedModel->$ownerKey] = $relatedModel;
        }

        // Attach related models
        foreach ($models as $model) {
            $relatedModel = $lookup[$model->$foreignKey] ?? null;
            $model->setRelation($relationName, $relatedModel);
        }
    }

    /**
     * Load hasOne relationships
     */
    protected function loadHasOne($models, $relation, $relationName)
    {
        $foreignKey = $relation->foreignKey;
        $localKey = $relation->localKey;
        $relatedClass = $relation->related;

        // Get all local key values
        $localKeys = [];
        foreach ($models as $model) {
            if ($model->$localKey) {
                $localKeys[] = $model->$localKey;
            }
        }

        if (empty($localKeys)) {
            return;
        }

        // Load related models
        $relatedModels = $relatedClass::whereIn($foreignKey, $localKeys)->get();
        
        // Create lookup array
        $lookup = [];
        foreach ($relatedModels as $relatedModel) {
            $lookup[$relatedModel->$foreignKey] = $relatedModel;
        }

        // Attach related models
        foreach ($models as $model) {
            $relatedModel = $lookup[$model->$localKey] ?? null;
            $model->setRelation($relationName, $relatedModel);
        }
    }

    /**
     * Load hasMany relationships
     */
    protected function loadHasMany($models, $relation, $relationName)
    {
        $foreignKey = $relation->foreignKey;
        $localKey = $relation->localKey;
        $relatedClass = $relation->related;

        // Get all local key values
        $localKeys = [];
        foreach ($models as $model) {
            if ($model->$localKey) {
                $localKeys[] = $model->$localKey;
            }
        }

        if (empty($localKeys)) {
            return;
        }

        // Load related models
        $relatedModels = $relatedClass::whereIn($foreignKey, $localKeys)->get();
        
        // Group by foreign key
        $grouped = [];
        foreach ($relatedModels as $relatedModel) {
            $grouped[$relatedModel->$foreignKey][] = $relatedModel;
        }

        // Attach related models
        foreach ($models as $model) {
            $relatedModels = $grouped[$model->$localKey] ?? [];
            $model->setRelation($relationName, $relatedModels);
        }
    }

    /**
     * Load belongsToMany relationships
     */
    protected function loadBelongsToMany($models, $relation, $relationName)
    {
        $foreignKey = $relation->foreignKey;
        $relatedKey = $relation->relatedKey;
        $table = $relation->table;
        $relatedClass = $relation->related;

        // Get all parent IDs
        $parentIds = [];
        foreach ($models as $model) {
            if ($model->id) {
                $parentIds[] = $model->id;
            }
        }

        if (empty($parentIds)) {
            return;
        }

        // Load pivot data
        $pivotData = $this->db->fetchAll(
            "SELECT {$foreignKey}, {$relatedKey} FROM {$table} WHERE {$foreignKey} IN (" . 
            str_repeat('?,', count($parentIds) - 1) . "?)",
            $parentIds
        );

        if (empty($pivotData)) {
            return;
        }

        // Get related IDs
        $relatedIds = array_unique(array_column($pivotData, $relatedKey));
        
        // Load related models
        $relatedModels = $relatedClass::whereIn('id', $relatedIds)->get();
        
        // Create lookup
        $lookup = [];
        foreach ($relatedModels as $relatedModel) {
            $lookup[$relatedModel->id] = $relatedModel;
        }

        // Group by parent ID
        $grouped = [];
        foreach ($pivotData as $pivot) {
            $parentId = $pivot[$foreignKey];
            $relatedId = $pivot[$relatedKey];
            if (isset($lookup[$relatedId])) {
                $grouped[$parentId][] = $lookup[$relatedId];
            }
        }

        // Attach related models
        foreach ($models as $model) {
            $relatedModels = $grouped[$model->id] ?? [];
            $model->setRelation($relationName, $relatedModels);
        }
    }

    /**
     * Get model class from table name
     */
    protected function getModelClass()
    {
        // This is a simplified approach - in a real implementation,
        // you might want to maintain a registry of table-to-model mappings
        $className = ucfirst(rtrim($this->table, 's'));
        return "App\\Models\\{$className}";
    }

    /**
     * Get the raw SQL query (for debugging)
     */
    public function toSql()
    {
        return $this->buildSelectQuery();
    }
}