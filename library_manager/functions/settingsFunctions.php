<?php

//Function that returns user's data based on id value
function getLoggedInUserData(PDO $pdo, $id){
    $sql = 'SELECT name, surname, email, phone FROM users WHERE id = ?';
    $statement = $pdo -> prepare($sql);
    $statement->execute([$id]);
    $data = $statement->fetch(PDO :: FETCH_ASSOC);
    return $data;
}

//Function that updates user's data
function updateUserData(PDO $pdo, $id, $email, $phone, $newPass = "", $currentPass = ""){
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return ["success" => false, "message" => "User not found."];
    }


    if (!empty($newPass)) {
        if (empty($currentPass) || !password_verify($currentPass, $user['password'])) {
            return ["success" => false, "message" => "Current password is incorrect."];
        }
        $hashedPass = password_hash($newPass, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET email = ?, phone = ?, password = ? WHERE id = ?";
        $params = [$email, $phone, $hashedPass, $id];
    } else {
        $sql = "UPDATE users SET  email = ?, phone = ? WHERE id = ?";
        $params = [$email, $phone, $id];
    }

    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($params);

    return [
        "success" => $success,
        "message" => $success ? "Profile updated successfully." : "Update failed."
    ];
}

?>


