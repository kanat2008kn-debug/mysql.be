<?php 
	require 'db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $sql = "SELECT * FROM `companies`"; //WHERE `age` > 22"
        $query = $connection->query($sql);
        $companies = $query->fetchAll();
        
        echo json_encode([
            'companies' => $companies
        ]);
		exit();
    }