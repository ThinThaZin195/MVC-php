<?php
class QueryBuilder
{
    protected $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    public function selectAll($table)
    {
        $statement = $this->pdo->prepare("SELECT * FROM $table");
        $statement->execute();
        $users = $statement->fetchAll(PDO::FETCH_OBJ);
        return $users;
    }
    public function insert($data, $tableName)
    {


        $getData = array_keys($data);
        $cols = implode(',', $getData);

        $questionMarks = "";
        foreach ($getData as $value) {
            $questionMarks .= "?,";
        }

        $questionMarks = rtrim($questionMarks, ",");
        var_dump($questionMarks);
        $sql = "INSERT INTO $tableName ($cols) VALUES ($questionMarks)";
        $statement = $this->pdo->prepare($sql);
        $statement->execute(array_values($data));
        var_dump(array_values($data));
    }
}
