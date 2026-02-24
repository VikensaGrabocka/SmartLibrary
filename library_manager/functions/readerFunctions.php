<?php

//Function that returns all readers
function getReaders(PDO $pdo){
    $sql = "SELECT id, name, surname, birth_date, phone, street, city, email, joined_date
            FROM users WHERE role = 'member'";
    $result = $pdo->query($sql);
    $readers  = $result->fetchAll(PDO::FETCH_ASSOC);
    return $readers;
}


//Function that returns the number of registered readers
function getNumReaders(PDO $pdo){
    $sql = "SELECT COUNT(name) AS numReaders FROM users WHERE role = 'member'";
    $result = $pdo->query($sql);
    $readers  = $result->fetch(PDO::FETCH_ASSOC);
    $numReaders = (int)$readers['numReaders'];
    return $numReaders;
}

//Function that searches for a reader 
function searchReader(PDO $pdo, $searchTerm){
    $searchTerm = "%".$searchTerm."%";
    $sql = "SELECT id, name, surname, birth_date, phone, street, city, email, joined_date 
            FROM users
            WHERE (id LIKE ? OR name LIKE ?
            OR email LIKE ? OR city LIKE ?
            OR surname LIKE ? ) AND role = 'member'";
    $statement = $pdo->prepare($sql); 
    $statement->execute([$searchTerm,$searchTerm,$searchTerm,$searchTerm,$searchTerm]);
    $readers = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $readers;
}

?>
