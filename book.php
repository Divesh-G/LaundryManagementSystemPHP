<?php
   session_start();
   if (!isset($_SESSION["client_email"])) {
       header("Location: login.php"); // Redirect to login if not logged in
       exit();
   }
?><!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>book session</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   <?php
   include 'includes/connect.php';
   
   // Generate CSRF token
   if (!isset($_SESSION['csrf_token'])) {
       $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
   }
   
   // Get selected service from URL parameter
   $selectedServiceId = isset($_GET['service']) ? (int)$_GET['service'] : (isset($_GET['service_id']) ? (int)$_GET['service_id'] : null);
   
   // Initialize variables to prevent undefined variable warnings
   $nameFromDB = '';
   $emailFromDB = $_SESSION["client_email"] ?? '';
   $phoneFromDB = '';
   $addressFromDB = '';

   if (!empty($emailFromDB)) {
       try {
           $stmt = $conn->prepare("SELECT name, email, phone, address FROM clients WHERE email = ?");
           $stmt->execute([$emailFromDB]);
           $row = $stmt->fetch(PDO::FETCH_ASSOC);

           if ($row) {
              $nameFromDB = $row["name"] ?? '';
              $emailFromDB = $row["email"] ?? '';
              $phoneFromDB = $row["phone"] ?? '';
              $addressFromDB = $row["address"] ?? '';
           }
       } catch (PDOException $e) {
           error_log('Database error: ' . $e->getMessage());
       }
   }
   ?>

<?php include 'includes/header.php'; ?>


<div class="page-header">
   <h1>Book Your Service</h1>
   <p>Schedule your laundry pickup and delivery</p>
</div>

<section class="booking-section">
   <div class="booking-container">
      <div class="booking-card">
         <div class="booking-header">
            <div class="booking-icon">
               <i class="fas fa-calendar-check"></i>
            </div>
            <h2>New Booking</h2>
            <p>Fill in the details below to schedule your service</p>
         </div>

         <form action="book_form.php" method="post" class="booking-form">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            <!-- Service & Date Section -->
            <div class="form-section">
               <h3><i class="fas fa-cog"></i> Service Details</h3>
               <div class="form-grid">
                  <div class="input-group">
                     <label for="servicetype"><i class="fas fa-list"></i> Service Type</label>
                     <select name="servicetype" id="servicetype" required onchange="updatePricing()">
                        <option value="">Select Service</option>
                        <?php
                        try {
                           $services_stmt = $conn->prepare("SELECT id, name FROM services ORDER BY name");
                           $services_stmt->execute();
                           $services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);
                           foreach($services as $service) {
                              $selected = ($selectedServiceId && $selectedServiceId == $service['id']) ? 'selected' : '';
                              echo '<option value="' . htmlspecialchars($service['id']) . '" ' . $selected . '>' . htmlspecialchars($service['name']) . '</option>';
                           }
                        } catch (PDOException $e) {
                           echo '<option value="">Error loading services</option>';
                        }
                        ?>
                     </select>
                  </div>
                  
                  <div class="input-group">
                     <label for="date"><i class="fas fa-calendar"></i> Pickup Date</label>
                     <input type="date" id="date" name="date" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                  </div>
                  
                  <div class="input-group">
                     <label for="time"><i class="fas fa-clock"></i> Preferred Time</label>
                     <select name="time" id="time" required>
                        <option value="">Select Time</option>
                        <option value="morning">Morning (9 AM - 12 PM)</option>
                        <option value="afternoon">Afternoon (12 PM - 4 PM)</option>
                        <option value="evening">Evening (4 PM - 7 PM)</option>
                     </select>
                  </div>
                  
                  <div class="input-group">
                     <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                     <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phoneFromDB); ?>" required>
                  </div>
                  
                  <div class="input-group full-width">
                     <label for="pickup_address"><i class="fas fa-map-marker-alt"></i> Pickup Address</label>
                     <textarea id="pickup_address" name="pickup_address" placeholder="Enter complete pickup address with landmarks..." rows="2" required><?php echo htmlspecialchars($addressFromDB); ?></textarea>
                  </div>
               </div>
            </div>

            <!-- Items Section -->
            <div class="form-section">
               <h3><i class="fas fa-tshirt"></i> Item Quantities</h3>
               <div class="items-grid">
                  <div class="item-counter">
                     <label>Top Wear</label>
                     <div class="counter">
                        <button type="button" onclick="decreaseCount('topwear')">-</button>
                        <input type="number" id="topwear" name="topwear" value="0" min="0" readonly>
                        <button type="button" onclick="increaseCount('topwear')">+</button>
                     </div>
                     <small>Shirts, T-shirts, Tops</small>
                  </div>
                  
                  <div class="item-counter">
                     <label>Bottom Wear</label>
                     <div class="counter">
                        <button type="button" onclick="decreaseCount('bottomwear')">-</button>
                        <input type="number" id="bottomwear" name="bottomwear" value="0" min="0" readonly>
                        <button type="button" onclick="increaseCount('bottomwear')">+</button>
                     </div>
                     <small>Pants, Jeans, Skirts</small>
                  </div>
                  
                  <div class="item-counter">
                     <label>Woolen Items</label>
                     <div class="counter">
                        <button type="button" onclick="decreaseCount('woolen')">-</button>
                        <input type="number" id="woolen" name="woolen" value="0" min="0" readonly>
                        <button type="button" onclick="increaseCount('woolen')">+</button>
                     </div>
                     <small>Sweaters, Jackets</small>
                  </div>
                  
                  <div class="item-counter">
                     <label>Others</label>
                     <div class="counter">
                        <button type="button" onclick="decreaseCount('others')">-</button>
                        <input type="number" id="others" name="others" value="0" min="0" readonly>
                        <button type="button" onclick="increaseCount('others')">+</button>
                     </div>
                     <small>Bedsheets, Curtains</small>
                  </div>
               </div>
            </div>

            <!-- Additional Details -->
            <div class="form-section">
               <h3><i class="fas fa-comment"></i> Additional Information</h3>
               <div class="input-group full-width">
                  <label for="description"><i class="fas fa-sticky-note"></i> Special Instructions</label>
                  <textarea id="description" name="description" placeholder="Any special care instructions, stain details, or delivery preferences..." rows="3"></textarea>
               </div>
            </div>

            <!-- Price Display -->
            <div class="price-section">
               <div class="quantity-display">
                  <span>Total Items:</span>
                  <span class="quantity-amount"><span id="totalQuantity">0</span> pieces</span>
               </div>
               <div class="price-display">
                  <span>Estimated Total:</span>
                  <span class="price-amount">रु. <span id="totalPrice">0</span></span>
               </div>
               <div class="pricing-info" id="pricingInfo" style="display: none;">
                  <small>Price breakdown:</small>
                  <div class="price-breakdown">
                     <span id="topwearPrice">Top Wear: 0 × रु.0 = रु.0</span>
                     <span id="bottomwearPrice">Bottom Wear: 0 × रु.0 = रु.0</span>
                     <span id="woolenPrice">Woolen: 0 × रु.0 = रु.0</span>
                     <span id="othersPrice">Others: 0 × रु.0 = रु.0</span>
                  </div>
               </div>
            </div>

            <div class="form-actions">
               <button type="submit" name="send" class="btn-book">
                  <i class="fas fa-check"></i> Book Service
               </button>
            </div>
         </form>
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
   margin: 0 0 0.5rem 0;
   position: relative;
   z-index: 2;
   text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
   background: linear-gradient(45deg, #ffffff, #e8f4fd);
   -webkit-background-clip: text;
   -webkit-text-fill-color: transparent;
   background-clip: text;
}

.page-header p {
   font-size: 1.3rem;
   opacity: 0.95;
   margin: 0;
   position: relative;
   z-index: 2;
   text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2);
}

.booking-section {
   padding: 4rem 2rem;
   background: #f8fafc;
   min-height: 80vh;
}

.booking-container {
   max-width: 1200px;
   margin: 0 auto;
   font-size: 1.3rem;
}

.booking-card {
   background: white;
   border-radius: 20px;
   box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
   overflow: hidden;
}

.booking-header {
   background: white;
   color: #4a5568;
   text-align: center;
   padding: 2rem;
   border-bottom: 1px solid #e2e8f0;
}

.booking-icon {
   font-size: 3rem;
   color: #667eea;
   margin-bottom: 1rem;
}

.booking-header h2 {
   font-size: 2.2rem;
   margin-bottom: 0.5rem;
   color: #2d3748;
}

.booking-header p {
   color: #718096;
   font-size: 1.1rem;
}

.booking-form {
   padding: 4rem;
}

.form-section {
   margin-bottom: 4rem;
}

.form-section h3 {
   color: #2d3748;
   font-size: 1.5rem;
   margin-bottom: 2rem;
   padding-bottom: 0.8rem;
   border-bottom: 2px solid #e2e8f0;
}

.form-section h3 i {
   color: #667eea;
   margin-right: 0.5rem;
}

.form-grid {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
   gap: 2rem;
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
   color: #667eea;
   margin-right: 0.5rem;
   width: 16px;
}

.input-group input, .input-group select, .input-group textarea {
   padding: 1.5rem 1.8rem;
   border: 2px solid #e2e8f0;
   border-radius: 12px;
   font-size: 1.5rem;
   transition: all 0.3s ease;
   background: #f8fafc;
}

.input-group input:focus, .input-group select:focus, .input-group textarea:focus {
   outline: none;
   border-color: #667eea;
   background: white;
   box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.items-grid {
   display: grid;
   grid-template-columns: repeat(2, 1fr);
   gap: 2.5rem;
}

.item-counter {
   padding: 2.5rem;
   background: #ffffff;
   border-radius: 20px;
   border: 1px solid #e2e8f0;
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
   position: relative;
   overflow: hidden;
}

.item-counter::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   height: 4px;
   background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
   transform: scaleX(0);
   transition: transform 0.3s ease;
}

.item-counter:hover::before {
   transform: scaleX(1);
}

.item-counter:hover {
   box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
   transform: translateY(-4px);
}

.item-counter label {
   font-weight: 600;
   color: #1a202c;
   display: block;
   margin-bottom: 1.8rem;
   font-size: 1.3rem;
   text-align: center;
   letter-spacing: 0.5px;
}

.counter {
   display: flex;
   align-items: center;
   justify-content: center;
   gap: 2rem;
   margin-bottom: 1.2rem;
   background: #f7fafc;
   padding: 1.2rem 2rem;
   border-radius: 16px;
   border: 1px solid #e2e8f0;
}

.counter button {
   width: 48px;
   height: 48px;
   border: none;
   background: #ffffff;
   color: #667eea;
   border: 2px solid #667eea;
   border-radius: 12px;
   font-size: 1.6rem;
   font-weight: 600;
   cursor: pointer;
   transition: all 0.3s ease;
   display: flex;
   align-items: center;
   justify-content: center;
}

.counter button:hover {
   background: #667eea;
   color: white;
   transform: translateY(-2px);
   box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
}

.counter button:active {
   transform: translateY(0);
}

.counter input {
   width: 90px;
   text-align: center;
   font-weight: 700;
   font-size: 1.5rem;
   color: #2d3748;
   border: none;
   background: white;
   border-radius: 8px;
   padding: 0.5rem;
   box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.06);
}

.item-counter small {
   color: #718096;
   font-size: 1rem;
   display: block;
   text-align: center;
   font-weight: 400;
   margin-top: 0.5rem;
}

.price-section {
   background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
   padding: 2rem;
   border-radius: 16px;
   margin-bottom: 2rem;
   border: 2px solid #e2e8f0;
   transition: all 0.3s ease;
}

.price-section:hover {
   border-color: #667eea;
   box-shadow: 0 8px 25px rgba(102, 126, 234, 0.1);
}

.pricing-info {
   margin-top: 1.5rem;
   padding-top: 1.5rem;
   border-top: 1px solid #e2e8f0;
}

.pricing-info small {
   color: #718096;
   font-weight: 600;
   display: block;
   margin-bottom: 1rem;
}

.price-breakdown {
   display: grid;
   grid-template-columns: repeat(2, 1fr);
   gap: 0.8rem;
}

.price-breakdown span {
   background: white;
   padding: 0.8rem 1rem;
   border-radius: 8px;
   border: 1px solid #e2e8f0;
   font-size: 1.2rem;
   color: #4a5568;
   font-weight: 500;
}

.quantity-display {
   display: flex;
   justify-content: space-between;
   align-items: center;
   font-size: 1.4rem;
   font-weight: 600;
   margin-bottom: 1rem;
   padding-bottom: 1rem;
   border-bottom: 1px solid #e2e8f0;
}

.quantity-amount {
   color: #667eea;
   font-size: 1.6rem;
}

.price-display {
   display: flex;
   justify-content: space-between;
   align-items: center;
   font-size: 1.4rem;
   font-weight: 600;
}

.price-amount {
   color: #667eea;
   font-size: 1.8rem;
}

.form-actions {
   text-align: center;
}

.btn-book {
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   color: white;
   border: none;
   padding: 1.8rem 4rem;
   border-radius: 12px;
   font-size: 1.4rem;
   font-weight: 600;
   cursor: pointer;
   transition: all 0.3s ease;
   box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-book:hover {
   transform: translateY(-2px);
   box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Custom Scrollbar */
::-webkit-scrollbar {
   width: 12px;
}

::-webkit-scrollbar-track {
   background: linear-gradient(180deg, #f1f3f4 0%, #e8eaed 100%);
   border-radius: 10px;
   box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
}

::-webkit-scrollbar-thumb {
   background: linear-gradient(180deg, #667eea 0%, #764ba2 50%, #667eea 100%);
   border-radius: 10px;
   border: 2px solid #f1f3f4;
   box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
   transition: all 0.3s ease;
}

::-webkit-scrollbar-thumb:hover {
   background: linear-gradient(180deg, #764ba2 0%, #667eea 50%, #764ba2 100%);
   box-shadow: 0 4px 15px rgba(102, 126, 234, 0.5);
   transform: scale(1.1);
}

::-webkit-scrollbar-thumb:active {
   background: linear-gradient(180deg, #5a67d8 0%, #6b46c1 50%, #5a67d8 100%);
}

::-webkit-scrollbar-corner {
   background: #f1f3f4;
}

/* Firefox Scrollbar */
html {
   scrollbar-width: thin;
   scrollbar-color: #667eea #f1f3f4;
}

@media (max-width: 768px) {
   .form-grid {
      grid-template-columns: 1fr;
   }
   
   .items-grid {
      grid-template-columns: 1fr;
      gap: 2rem;
   }
   
   .booking-form {
      padding: 2rem;
   }
   
   .item-counter {
      padding: 2rem;
   }
   
   /* Mobile scrollbar */
   ::-webkit-scrollbar {
      width: 8px;
   }
}
</style>

<script>
let currentPricing = { 'Top Wear': 0, 'Bottom Wear': 0, 'Woolen': 0, 'Others': 0 };

// Auto-load pricing if service is pre-selected
document.addEventListener('DOMContentLoaded', function() {
   const serviceSelect = document.getElementById('servicetype');
   if (serviceSelect.value) {
      updatePricing();
   }
});

function increaseCount(id) {
   const input = document.getElementById(id);
   input.value = parseInt(input.value) + 1;
   calculatePrice();
}

function decreaseCount(id) {
   const input = document.getElementById(id);
   if (parseInt(input.value) > 0) {
      input.value = parseInt(input.value) - 1;
      calculatePrice();
   }
}

function updatePricing() {
   const serviceId = document.getElementById('servicetype').value;
   const pricingInfo = document.getElementById('pricingInfo');
   
   if (!serviceId) {
      currentPricing = { 'Top Wear': 0, 'Bottom Wear': 0, 'Woolen': 0, 'Others': 0 };
      pricingInfo.style.display = 'none';
      calculatePrice();
      return;
   }
   
   fetch('get_pricing.php?service_id=' + serviceId)
      .then(response => response.json())
      .then(data => {
         currentPricing = data;
         updatePricingDisplay();
         pricingInfo.style.display = 'block';
         calculatePrice();
      })
      .catch(error => {
         console.error('Error fetching pricing:', error);
         currentPricing = { 'Top Wear': 0, 'Bottom Wear': 0, 'Woolen': 0, 'Others': 0 };
         pricingInfo.style.display = 'none';
         calculatePrice();
      });
}

function updatePricingDisplay() {
   const topwear = parseInt(document.getElementById('topwear').value) || 0;
   const bottomwear = parseInt(document.getElementById('bottomwear').value) || 0;
   const woolen = parseInt(document.getElementById('woolen').value) || 0;
   const others = parseInt(document.getElementById('others').value) || 0;
   
   document.getElementById('topwearPrice').textContent = `Top Wear: ${topwear} × रु.${currentPricing['Top Wear'] || 0} = रु.${topwear * (currentPricing['Top Wear'] || 0)}`;
   document.getElementById('bottomwearPrice').textContent = `Bottom Wear: ${bottomwear} × रु.${currentPricing['Bottom Wear'] || 0} = रु.${bottomwear * (currentPricing['Bottom Wear'] || 0)}`;
   document.getElementById('woolenPrice').textContent = `Woolen: ${woolen} × रु.${currentPricing['Woolen'] || 0} = रु.${woolen * (currentPricing['Woolen'] || 0)}`;
   document.getElementById('othersPrice').textContent = `Others: ${others} × रु.${currentPricing['Others'] || 0} = रु.${others * (currentPricing['Others'] || 0)}`;
}

function calculatePrice() {
   const topwear = parseInt(document.getElementById('topwear').value) || 0;
   const bottomwear = parseInt(document.getElementById('bottomwear').value) || 0;
   const woolen = parseInt(document.getElementById('woolen').value) || 0;
   const others = parseInt(document.getElementById('others').value) || 0;
   
   const totalQuantity = topwear + bottomwear + woolen + others;
   
   const total = (topwear * (currentPricing['Top Wear'] || 0)) + 
                 (bottomwear * (currentPricing['Bottom Wear'] || 0)) + 
                 (woolen * (currentPricing['Woolen'] || 0)) + 
                 (others * (currentPricing['Others'] || 0));
   
   document.getElementById('totalQuantity').textContent = totalQuantity;
   document.getElementById('totalPrice').textContent = total;
   updatePricingDisplay();
}
</script>




<?php include 'includes/footer.php'; ?>



<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

</body>
</html>