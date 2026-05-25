<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>book</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   <?php
   session_start();
   if (!isset($_SESSION["client_email"])) {
      header("Location: login.php");
      exit;
   }
   
   include 'includes/connect.php';
   
   // Initialize variables to prevent undefined variable warnings
   $nameFromDB = '';
   $phoneFromDB = '';
   $addressFromDB = '';
   
   $emailFromDB = $_SESSION["client_email"] ?? '';

   if (!empty($emailFromDB)) {
       try {
           $stmt = $conn->prepare("SELECT name, phone, address, username, profile_picture FROM clients WHERE email = ?");
           $stmt->execute([$emailFromDB]);
           $user = $stmt->fetch(PDO::FETCH_ASSOC);

           if ($user) {
              $nameFromDB = $user["name"] ?? '';
              $phoneFromDB = $user["phone"] ?? '';
              $addressFromDB = $user["address"] ?? '';
              $usernameFromDB = $user["username"] ?? '';
              $profilePictureFromDB = $user["profile_picture"] ?? '';
           }
       } catch (PDOException $e) {
           error_log('Database error: ' . $e->getMessage());
       }
   }

/*
if ($result->num_rows > 0) {
   while($row = $result->fetch_assoc()) {
      $nameFromDB =  $row["name"];
      $phoneFromDB = $row["phone"];
      $addressFromDB = $row["address"];
   }
} else {
   echo "0 results";
}
$stmt->close();*/
   ?>

<?php include 'includes/header.php'; ?>


<div class="page-header">
   <h1>My Profile</h1>
</div>

<section class="profile-section">
   <div class="profile-container">
      <div class="profile-card">
         <div class="profile-header">
            <div class="profile-avatar">
               <?php if (!empty($profilePictureFromDB) && file_exists('uploads/profiles/' . $profilePictureFromDB)): ?>
                  <img src="uploads/profiles/<?php echo htmlspecialchars($profilePictureFromDB); ?>" alt="Profile Picture" class="profile-img">
               <?php else: ?>
                  <i class="fas fa-user-circle"></i>
               <?php endif; ?>
            </div>
            <h2>Update Your Profile</h2>
            <p>Keep your information up to date</p>
         </div>

         <form action="profile_form.php" method="post" enctype="multipart/form-data" class="profile-form">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            
            <div class="profile-picture-section">
               <label for="profile_picture"><i class="fas fa-camera"></i> Profile Picture</label>
               <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="file-input">
               <small>Choose a new profile picture (optional)</small>
            </div>
            
            <div class="form-grid">
               <div class="input-group">
                  <label for="name"><i class="fas fa-user"></i> Full Name</label>
                  <input id="name" type="text" placeholder="Enter your full name" name="name" required>
               </div>
               
               <div class="input-group">
                  <label for="username"><i class="fas fa-at"></i> Username</label>
                  <input id="username" type="text" placeholder="Enter your username" name="username" required>
               </div>
               
               <div class="input-group">
                  <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                  <input id="phone" type="tel" placeholder="Enter your phone number" name="phone" required>
               </div>
               
               <div class="input-group full-width">
                  <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
                  <input id="address" type="text" placeholder="Enter your address" name="address" required>
               </div>
            </div>
            
            <div class="form-actions">
               <button type="submit" name="send" class="btn-update">
                  <i class="fas fa-save"></i> Update Profile
               </button>
            </div>
         </form>
         
         <div class="additional-actions">
            <a href="password.php" class="password-link">
               <i class="fas fa-key"></i> Change Password
            </a>
         </div>
      </div>
   </div>
</section>

<style>
.page-header {
   background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #667eea 100%);
   position: relative;
   color: white;
   text-align: center;
   padding: 4rem 2rem;
   margin-bottom: 0;
   overflow: hidden;
}

.page-header::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   bottom: 0;
   background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="80" cy="40" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="40" cy="80" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
   opacity: 0.3;
}

.page-header::after {
   content: '';
   position: absolute;
   bottom: 0;
   left: 0;
   right: 0;
   height: 60px;
   background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 50%, transparent 100%);
   transform: skewY(-2deg);
   transform-origin: bottom left;
}

.page-header h1 {
   font-size: 3.5rem;
   font-weight: 700;
   margin: 0;
   position: relative;
   z-index: 2;
   text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
   background: linear-gradient(45deg, #ffffff, #e8f4fd);
   -webkit-background-clip: text;
   -webkit-text-fill-color: transparent;
   background-clip: text;
}

.profile-section {
   padding: 4rem 2rem;
   background: #f8fafc;
   min-height: 80vh;
}

.profile-container {
   max-width: 1200px;
   margin: 0 auto;
   font-size: 1.5rem;
}

.profile-card {
   background: white;
   border-radius: 20px;
   box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
   overflow: hidden;
}

.profile-header {
   background: white;
   color: #4a5568;
   text-align: center;
   padding: 2rem;
   border-bottom: 1px solid #e2e8f0;
}

.profile-avatar {
   font-size: 3rem;
   margin-bottom: 1rem;
   color: #667eea;
   position: relative;
}

.profile-img {
   width: 80px;
   height: 80px;
   border-radius: 50%;
   object-fit: cover;
   border: 3px solid #667eea;
}

.profile-picture-section {
   text-align: center;
   margin-bottom: 2rem;
   padding: 2rem;
   background: #f8fafc;
   border-radius: 12px;
   border: 2px dashed #e2e8f0;
}

.profile-picture-section label {
   font-weight: 600;
   color: #4a5568;
   margin-bottom: 1rem;
   font-size: 1.4rem;
   display: block;
}

.file-input {
   padding: 1rem;
   border: 2px solid #e2e8f0;
   border-radius: 8px;
   font-size: 1.1rem;
   background: white;
   width: 100%;
   max-width: 300px;
}

.profile-picture-section small {
   display: block;
   color: #718096;
   margin-top: 0.5rem;
}

.profile-header h2 {
   font-size: 2.2rem;
   margin-bottom: 0.5rem;
   font-weight: 600;
   color: #2d3748;
}

.profile-header p {
   color: #718096;
   font-size: 1.2rem;
}

.profile-form {
   padding: 4rem;
}

.form-grid {
   display: grid;
   grid-template-columns: 1fr 1fr;
   gap: 2.5rem;
   margin-bottom: 2.5rem;
}

.input-group {
   display: flex;
   flex-direction: column;
}

.input-group.full-width {
   grid-column: 1 / -1;
}

.input-group label {
   font-weight: 600;
   color: #4a5568;
   margin-bottom: 0.8rem;
   font-size: 1.4rem;
}

.input-group label i {
   margin-right: 0.5rem;
   color: #667eea;
   width: 16px;
}

.input-group input {
   padding: 1.5rem 1.8rem;
   border: 2px solid #e2e8f0;
   border-radius: 12px;
   font-size: 1.5rem;
   transition: all 0.3s ease;
   background: #f8fafc;
}

.input-group input:focus {
   outline: none;
   border-color: #667eea;
   background: white;
   box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-actions {
   text-align: center;
   margin-bottom: 2rem;
}

.btn-update {
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   color: white;
   border: none;
   padding: 1.5rem 3.5rem;
   border-radius: 12px;
   font-size: 1.4rem;
   font-weight: 600;
   cursor: pointer;
   transition: all 0.3s ease;
   box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-update:hover {
   transform: translateY(-2px);
   box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.additional-actions {
   text-align: center;
   padding: 2rem;
   border-top: 1px solid #e2e8f0;
   background: #f8fafc;
}

.password-link {
   color: #667eea;
   text-decoration: none;
   font-weight: 600;
   font-size: 1.1rem;
   transition: color 0.3s ease;
}

.password-link:hover {
   color: #764ba2;
}

.password-link i {
   margin-right: 0.5rem;
}

@media (max-width: 768px) {
   .form-grid {
      grid-template-columns: 1fr;
      gap: 1.5rem;
   }
   
   .profile-form {
      padding: 2rem;
   }
   
   .profile-header {
      padding: 2rem;
   }
}
</style>


<?php include 'includes/footer.php'; ?>

<!-- footer section ends -->
<script>
         document.getElementById("name").value = <?php echo json_encode($nameFromDB); ?>;
         document.getElementById("username").value = <?php echo json_encode($usernameFromDB ?? ''); ?>;
         document.getElementById("phone").value = <?php echo json_encode($phoneFromDB); ?>;
         document.getElementById("address").value = <?php echo json_encode($addressFromDB); ?>;
</script>








<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>