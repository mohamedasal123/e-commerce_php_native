<?php
session_start();
include("../admin/func/conn.php") ; 

function check_required_fields($data_array, $fields_list) {
    $errors = [];
    foreach ($fields_list as $field) {
        if (empty($data_array[$field])) {
            $errors[$field] = "$field is required"; 
        }
    }
    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['reg_post'])) {
        extract($_POST);
        
        
        $errors = check_required_fields($_POST, ['username', 'email', 'password']);

        $validation_rules = [
            [
                'field' => 'username',
                'cond'  => (strlen($username) <= 2), 
                'msg'   => "the name is at least 3 char"
            ],
            [
                'field' => 'email',
                'cond'  => (!filter_var($email, FILTER_VALIDATE_EMAIL)), 
                'msg'   => "email is not valid"
            ],
            [
                'field' => 'password',
                'cond'  => ($password != $confirm_password), 
                'msg'   => "passwords do not match"
            ],
            [
                'field' => 'password',
                'cond'  => (strlen($password) < 4), 
                'msg'   => "passwords must be at least 4 char"
            ]
        ];

        foreach ($validation_rules as $rule) {
            if ($rule['cond'] === true && !isset($errors[$rule['field']])) {
                $errors[$rule['field']] = $rule['msg'];
            }
        }

        if (!empty($email)) {
            $check_email = "SELECT * FROM users WHERE email = '$email'";
            $result = $conn->query($check_email);
            if ($result->num_rows > 0) {
                $errors['email'] = "email already exists";
            }
        }

        if (empty($errors)) {
            $users = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
            $sql = $conn->query($users);

            if ($sql) {
                $_SESSION['username'] = $username;
                $id_query = $conn->query("SELECT id FROM users WHERE email = '$email'");
                $user_data = $id_query->fetch_assoc();
                
                $_SESSION['email'] = $email;
                $_SESSION['id'] = $user_data['id'];

                header("Location: ../index.php");
                exit();
            } else {
                $_SESSION['errors'] = ["db_error" => "Database Error"];
                $_SESSION['old_data'] = $_POST;
                header("Location: ../rigestration.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $_POST;
            header("Location: ../rigestration.php");
            exit();
        }
// login
    } elseif (isset($_POST['login_post'])) {
        extract($_POST);
        
        $errors = check_required_fields($_POST, ['email', 'password']);

        if (empty($errors)) {
            $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $email;
                $_SESSION['id'] = $user['id'];

                if(isset($_POST['remember_me'])) {
                   $token = bin2hex(random_bytes(16));
                   $token_hash = hash('sha256', $token); 
                   $user_id = $user['id']; 
                   $sql_token  = "UPDATE users SET remember_token='$token_hash' WHERE id='$user_id'";
                   $conn->query($sql_token);
                   setcookie('remember_token'  , $token , time() + (24*60*60*30) , "/"); // 30 days
                   
                }

                header("Location: ../index.php");
                exit();
            } else {
                $_SESSION['errors'] = ["login_error" => "Wrong email or password"];
                $_SESSION['old_data'] = $_POST;
                header("Location: ../login.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $_POST;
            header("Location: ../login.php");
            exit();
        }
    }
}


// session_start();
// include("../admin/func/conn.php");

// if ($_SERVER['REQUEST_METHOD'] == "POST") {

//     if (isset($_POST['reg_post'])) {
//         extract($_POST);
//         $errors = [];

//         if (empty($username)) {
//             $errors['username'] = "the username is required";
//         } elseif (strlen($username) <= 2) {
//             $errors['username'] = "the name is at least 3 char";
//         }

//         if (empty($email)) {
//             $errors['email'] = 'the email is require';
//         } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//             $errors['email'] = "email is not valid";
//         }

//         if ($password != $confirm_password) {
//             $errors['password'] = "passwords do not match";
//         } elseif (empty($password)) {
//             $errors['password'] = "passwords is required";
//         } elseif (strlen($password) < 4) {
//             $errors['password'] = "passwords must be at least 4 char";
//         }

//         $check_email = "SELECT * FROM users WHERE email = '$email'";
//         $result = $conn->query($check_email);
//         if ($result->num_rows > 0) {
//             $errors['email'] = "email already exists";
//         }

//         if (empty($errors)) {
//             $users = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
//             $sql = $conn->query($users);

//             if ($sql) {
//                 $_SESSION['username'] = $username;
//                 $get_user = "SELECT id FROM users WHERE email = '$email'";
//                 $query_result = $conn->query($get_user);
//                 $user_data = $query_result->fetch_assoc();
//                 $_SESSION['email'] = $email;
//                 $_SESSION['id'] = $user_data['id'];
//                 header("Location: ../index.php");
//                 exit();
//             } else {
//                 $_SESSION['errors'] = ["db_error" => "Database Error"];
//                 $_SESSION['old_data'] = $_POST;
//                 header("Location: ../rigestration.php");
//                 exit();
//             }
//         } else {
//             $_SESSION['errors'] = $errors;
//             $_SESSION['old_data'] = $_POST;
//             header("Location: ../rigestration.php");
//             exit();
//         }
//     } elseif (isset($_POST['login_post'])) {
//         extract($_POST);
//         $errors = [];

//         if (empty($email)) {
//             $errors['email'] = "Email is required";
//         }
//         if (empty($password)) {
//             $errors['password'] = "Password is required";
//         }

//         if (empty($errors)) {
//             $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
//             $result = $conn->query($query);

//             if ($result->num_rows > 0) {
//                 $user = $result->fetch_assoc();
//                 $_SESSION['username'] = $user['username'];
//                 $_SESSION['email'] = $email;
//                 $_SESSION['id'] = $user['id'];
//                 header("Location: ../index.php");
//                 exit();
//             } else {
//                 $_SESSION['errors'] = ["login_error" => "Wrong email or password"];
//                 $_SESSION['old_data'] = $_POST;
//                 header("Location: ../login.php");
//                 exit();
//             }
//         } else {
//             $_SESSION['errors'] = $errors;
//             $_SESSION['old_data'] = $_POST;
//             header("Location: ../login.php");
//             exit();
//         }
//     }
// }
?>