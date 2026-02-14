$user = $_POST['username'];
$pass = md5($_POST['password']);

$q = $conn->query("SELECT * FROM users 
                   WHERE username='$user' 
                   AND password='$pass'");

if($q->num_rows > 0){
    $_SESSION['login']=true;
    header("Location: dashboard.php");
}
INSERT INTO `scada_utility` (`id`, `username`, `password`, `role`, `created_at`) VALUES (NULL, 'admin', MD5('admin123'), 'admin', UTC_TIMESTAMP());