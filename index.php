<?php
$nfts = [
  [
   "name" => "Omega-7 Protocol",
   "price" => "₱15,000.00",
   "brand" => "CyberCore Labs",
   "description" => "The rarest cybernetic fruit, granting power over data streams and AI entities.",
   "trait" => "Legendary",
   "rarity" => "0.05%",
   "image" => "imgs/nft1.png"
  ],

  [
   "name" => "Neon Blaze Core",
   "price" => "₱10,000.00",
   "brand" => "TechNova Industries", 
   "description" => "Unleash a torrent of energy through cyber flames. Only for the fearless.", 
   "trait" => "Epic",
   "rarity" => "0.1%",
   "image" => "imgs/nft2.png"
  ],

  [
   "name" => "Void Circuit",
   "price" => "₱7,000.00",
   "brand" => "ZeroPoint Co.",
   "description" => "A mysterious core that manipulates gravity within the digital realm.",
   "trait" => "Rare",
   "rarity" => "0.2%",
   "image" => "imgs/nft3.png"
  ],

  [
   "name" => "Cyber Nova Core",
   "price" => "₱20,000.00",
   "brand" => "NeoSystems",
   "description" => "A mythical relic containing the fusion energy of a dying digital sun.",
   "trait" => "Mythic",
   "rarity" => "0.03%",
   "image" => "imgs/nft4.png"
  ],
];
?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CyberCore NFT Collection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('imgs/bg1.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }
    
    .card-text { 
      color: #fff !important; 
    }
    
    .card-title {
      color: #0ff !important;
    } 

    .price-tag {
      font-weight: bold;
      background: linear-gradient(90deg, #00ffff, #007bff);
      background-clip: text;               
      -webkit-background-clip: text;      
      -webkit-text-fill-color: transparent; 
      text-shadow: 0 0 10px rgba(0, 255, 255, 0.5); 
      font-size: 1.1rem;
    }

    .nft-card {
      background: rgba(0, 0, 0, 0.6);
      border: 2px solid #0ff;
      border-radius: 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 0 15px rgba(0,255,255,0.4);
    }
    .nft-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 0 25px rgba(0,255,255,0.7);
    }
    .btn-detail {
      background-color: #0ff;
      color: #000;
      font-weight: bold;
      border: none;
      border-radius: 8px;
    }
    .btn-detail:hover {
      background-color: #00bcd4;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <h1 class="text-center mb-5">⚡ CyberCore NFT Collection ⚡</h1>
    <div class="row g-4">

      <?php foreach ($nfts as $index => $nft) { ?>
        <div class="col-lg-3 col-md-6 col-sm-12">
          <div class="card nft-card text-center h-100">
            <div class="image-container p-3">
              <img src="<?php echo $nft['image']; ?>" 
              alt="<?php echo $nft['name']; ?>" class="card-img-top img-fluid rounded">
            </div>
            <div class="card-body">
              <h5 class="card-title"><?php echo $nft['name']; ?></h5>
              <p class="card-text text-muted"><?php echo $nft['description']; ?></p>
              <p><strong></strong> <span class="price-tag"><?php echo $nft['price']; ?></span></p>
              <a href="details.php?id=<?php echo $index; ?>" class="btn btn-detail">👁 View Details</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
