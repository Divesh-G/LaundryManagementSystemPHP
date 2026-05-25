<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Service Packages - Laundry Management System</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   
   <style>
      .packages .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
         gap: 2.5rem;
         max-width: 1800px;
         width: 98%;
         margin: 0 auto;
         padding: 2rem;
      }
      
      .packages .box {
         background: white;
         border-radius: 15px;
         box-shadow: 0 8px 25px rgba(0,0,0,0.1);
         overflow: hidden;
         transition: all 0.3s ease;
         border: 1px solid #e9ecef;
         min-height: 600px;
         height: auto;
         display: flex;
         flex-direction: column;
      }
      
      .packages .box:hover {
         transform: translateY(-10px);
         box-shadow: 0 15px 35px rgba(0,0,0,0.15);
      }
      
      .packages .box .image {
         height: 250px;
         overflow: hidden;
         position: relative;
      }
      
      .packages .box .image img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         transition: transform 0.3s ease;
      }
      
      .packages .box:hover .image img {
         transform: scale(1.1);
      }
      
      .packages .box .content {
         padding: 2rem;
         flex: 1;
         display: flex;
         flex-direction: column;
      }
      
      .packages .box .content h3 {
         font-size: 1.8rem;
         color: #333;
         margin-bottom: 1rem;
         font-weight: 600;
      }
      
      .pricing-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
         gap: 1rem;
         margin: 1.5rem 0;
      }
      
      .price-item {
         background: #f8f9fa;
         padding: 1rem;
         border-radius: 8px;
         text-align: center;
         border-left: 4px solid var(--main-color);
      }
      
      .price-item h4 {
         font-size: 1.2rem;
         color: #666;
         margin-bottom: 0.5rem;
         text-transform: uppercase;
         letter-spacing: 0.5px;
      }
      
      .price-item .price {
         font-size: 1.6rem;
         font-weight: 700;
         color: var(--main-color);
      }
      
      .price-item small {
         font-size: 1rem;
      }
      
      .service-description {
         color: #666;
         font-size: 1.3rem;
         line-height: 1.6;
         margin-bottom: 1.5rem;
      }
      
      .no-pricing {
         background: #fff3cd;
         color: #856404;
         padding: 1rem;
         border-radius: 8px;
         text-align: center;
         font-style: italic;
      }
      
      .book-btn {
         background: linear-gradient(135deg, var(--main-color) 0%, #9b59b6 100%);
         color: white;
         padding: 15px 30px;
         border: none;
         border-radius: 8px;
         font-size: 1.3rem;
         font-weight: 600;
         cursor: pointer;
         text-decoration: none;
         display: inline-flex;
         align-items: center;
         gap: 8px;
         margin-top: auto;
         transition: all 0.3s ease;
         width: 100%;
         justify-content: center;
      }
      
      .book-btn:hover {
         transform: translateY(-2px);
         box-shadow: 0 8px 20px rgba(142, 68, 173, 0.3);
         background: linear-gradient(135deg, #9b59b6 0%, var(--main-color) 100%);
      }
   </style>

</head>
<body>
   <?php
      include 'includes/connect.php';
      
      // Fetch all services with their pricing
      try {
          $services_stmt = $conn->prepare("
              SELECT s.id, s.name, s.description, s.image 
              FROM services s 
              ORDER BY s.name
          ");
          $services_stmt->execute();
          $services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
          error_log('Database error: ' . $e->getMessage());
          $services = [];
      }
   ?>
   

<?php include 'includes/header.php'; ?>


<div class="heading" style="background:url(images/home_second.jpg) no-repeat">
   <h1>Price Details</h1>
</div>


<section class="packages">
   <center>
      <h1 class="heading-title">Service Packages & Pricing</h1>
   </center>

   <div class="box-container">
      <?php if (count($services) > 0): ?>
         <?php foreach ($services as $service): ?>
            <div class="box">
               <div class="image">
                  <?php 
                     // Check for service image from database
                     $image_path = 'images/machine_wash.jpg'; // Default fallback
                     
                     if (!empty($service['image']) && $service['image'] !== 'default.jpg') {
                         $db_image_path = 'uploads/services/' . htmlspecialchars($service['image']);
                         if (file_exists($db_image_path)) {
                             $image_path = $db_image_path;
                         }
                     }
                  ?>
                  <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
               </div>
               
               <div class="content">
                  <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                  
                  <?php if (!empty($service['description'])): ?>
                     <div class="service-description">
                        <?php echo htmlspecialchars($service['description']); ?>
                     </div>
                  <?php endif; ?>
                  
                  <?php
                     // Fetch pricing for this service
                     try {
                         $pricing_stmt = $conn->prepare("
                             SELECT item_type, price 
                             FROM pricing 
                             WHERE service_id = ? 
                             ORDER BY 
                                CASE item_type 
                                   WHEN 'Top Wear' THEN 1
                                   WHEN 'Bottom Wear' THEN 2
                                   WHEN 'Woolen' THEN 3
                                   WHEN 'Others' THEN 4
                                   ELSE 5
                                END
                         ");
                         $pricing_stmt->execute([$service['id']]);
                         $prices = $pricing_stmt->fetchAll(PDO::FETCH_ASSOC);

                         if (count($prices) > 0): ?>
                            <div class="pricing-grid">
                               <?php 
                               $all_types = ['Top Wear', 'Bottom Wear', 'Woolen', 'Others'];
                               foreach ($all_types as $type): 
                                  $found_price = null;
                                  foreach ($prices as $price) {
                                     if ($price['item_type'] == $type) {
                                        $found_price = $price;
                                        break;
                                     }
                                  }
                               ?>
                                  <div class="price-item">
                                     <h4><?php echo htmlspecialchars($type); ?></h4>
                                     <div class="price">
                                        <?php if ($found_price): ?>
                                           रु<?php echo number_format($found_price['price'], 0); ?>
                                        <?php else: ?>
                                           <span style="color: #999;">N/A</span>
                                        <?php endif; ?>
                                     </div>
                                     <small>per piece</small>
                                  </div>
                               <?php endforeach; ?>
                            </div>
                         <?php else: ?>
                            <div class="no-pricing">
                               <i class="fas fa-info-circle"></i>
                               Pricing will be updated soon
                            </div>
                         <?php endif;
                     } catch (PDOException $e) {
                         error_log('Pricing fetch error: ' . $e->getMessage());
                         echo '<div class="no-pricing"><i class="fas fa-exclamation-triangle"></i> Unable to load pricing</div>';
                     }
                  ?>
                  
                  <a href="book.php?service=<?php echo $service['id']; ?>" class="book-btn">
                     <i class="fas fa-calendar-check"></i>
                     Book This Service
                  </a>
               </div>
            </div>
         <?php endforeach; ?>
      <?php else: ?>
         <div style="text-align: center; padding: 3rem; color: #666;">
            <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>No Services Available</h3>
            <p>Services will be added soon. Please check back later.</p>
         </div>
      <?php endif; ?>
   </div>

   <center>
      <div class="load-more">
         <a href="book.php" class="btn">
            <i class="fas fa-calendar-check"></i>
            Book Service Now
         </a>
      </div>
   </center>
</section>


<?php include 'includes/footer.php'; ?>









<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

</body>
</html>