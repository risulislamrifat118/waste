<?php 
    // Start session and process login BEFORE any HTML output
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    include '../dbConnection.php';
    
    $login_error = '';
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && password_verify($password, $user['password'])){
             $_SESSION['user_id'] = $user['id'];
             $_SESSION['user_role'] = $user['role'];
             $_SESSION['user_name'] = $user['full_name'];
             
             if($user['role'] == 'ADMIN'){
                 header("Location: /wasteManagement/Waste-Management-System/pages/Admin/AdminDashboard.php");
                exit();
            } elseif($user['role'] == 'COLLECTOR'){
                header("Location: /wasteManagement/Waste-Management-System/pages/Collector/CollectorDashboard.php");
                exit();
            } elseif($user['role'] == 'RESIDENT'){
                 header("Location: /wasteManagement/Waste-Management-System/pages/Resident/ResidentPortal.php");
                exit();
            } elseif($user['role'] == 'CENTER_CONTROLLER'){
                 header("Location: /wasteManagement/Waste-Management-System/pages/Recycle-Center/WasteRequests.php");
                exit();
            } else {
                $login_error = 'Invalid user role!';
            }
        }else{
            $login_error = 'Invalid email or password!';
        }
    }

    // Now include navbar (which outputs HTML)
    $page_title = "EcoWaste | Login";
    include '../includes/navbar.php'; 
?>

<!-- Add login.css after the navbar include -->
<link rel="stylesheet" href="styles/login.css">

<div class="body">
    <div class="login-card">
        <h1>Log In</h1>
        <p class="subtitle">Please fill your details for log in</p>

        <?php if ($login_error): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $login_error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input name="email" type="text" class="input-field" placeholder="Enter you email here" required>
            <input name="password" type="password" class="input-field" placeholder="Password" required>
            
            <a href="#" class="forgot-password">Forgotten Password?</a>
            
            <button type="submit" class="login-btn">Log In</button>
        </form>
        <p class="footer-text">
            Don't have an account? <a style="text-decoration: none;" href="/wasteManagement/Waste-Management-System/Auth/signup.php">Sign Up</a>
        </p>
    </div>
</div>

<script>
// Helper function to select
const $ = s => document.querySelector(s);
const $$ = s => document.querySelectorAll(s);

/* INPUT FOCUS EFFECT */
$$('.input-field').forEach(input => {
    input.addEventListener('focus', () => {
        input.style.backgroundColor = '#e0f0d9';
        input.style.boxShadow = '0 0 5px #96c078';
    });
    input.addEventListener('blur', () => {
        input.style.backgroundColor = '#dfe6d9';
        input.style.boxShadow = 'none';
    });
});

/* SHOW/HIDE PASSWORD TOGGLE */
const passwordInput = document.querySelector('input[type="password"]');

const toggleBtn = document.createElement('span');
toggleBtn.innerText = '👁️';
toggleBtn.style = `
position: absolute; right: 15px; top: 52%;
transform: translateY(-50%);
cursor: pointer; font-size: 16px;
`;

const loginCard = document.querySelector('.login-card');
loginCard.style.position = 'relative';
passwordInput.parentNode.appendChild(toggleBtn);

toggleBtn.addEventListener('click', () => {
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.innerText = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.innerText = '👁️';
    }
});

/* FORGOT PASSWORD ALERT */
$('.forgot-password').addEventListener('click', e => {
    alert("🔑 Please contact support to reset your password!");
});

/* BUTTON ANIMATION ON CLICK */
$('.login-btn').addEventListener('mousedown', () => {
    $('.login-btn').style.transform = 'scale(0.95)';
});
$('.login-btn').addEventListener('mouseup', () => {
    $('.login-btn').style.transform = 'scale(1)';
});
</script>

<?php include '../includes/footer.php'; ?>