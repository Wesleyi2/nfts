<?php
$nfts = [
  [
   "Omega-7 Protocol",
   "₱15,000.00",
   "CyberCore Labs",
   "The rarest cybernetic fruit, granting power over data streams and AI entities.",
   "Legendary",
   "imgs/nft1.png",
   "Processor: Quantum A7 | Power: AI Control | Class: High-tier"
],
  [
    "Neon Blaze Core",
    "₱10,000.00",
    "TechNova Industries",
    "Unleash a torrent of energy through cyber flames. Only for the fearless.",
    "Epic",
    "imgs/nft2.png",
    "Processor: Plasma Gen-5 | Element: Fire | Class: Mid-tier"
  ],
  [
    "Void Circuit",
    "₱7,000.00",
    "ZeroPoint Co.",
    "A mysterious core that manipulates gravity within the digital realm.",
    "Rare",
    "imgs/nft3.png",
    "Processor: Void-X | Gravity Field: 5G | Class: Experimental"
  ],
  [
    "Cyber Nova Core",
    "₱20,000.00",
    "NeoSystems",
    "A mythical relic containing the fusion energy of a dying digital sun.",
    "Mythic",
    "imgs/nft4.png",
    "Processor: Nova Reactor | Energy: Fusion | Class: Ultimate"
    ]
];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$nft = $nfts[$id];
?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $nft[0]; ?> - NFT Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('imgs/bg1.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }
    .detail-card {
      background: rgba(0, 0, 0, 0.6);
      border: 2px solid #0ff;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,255,255,0.5);
      padding: 30px;
      backdrop-filter: blur(8px);
    }
    .btn-back, .btn-buy, .btn-cart {
      margin: 10px;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="detail-card">
      <div class="row align-items-center">
        <div class="col-md-5 text-center">
          <img src="<?php echo $nft[5]; ?>" alt="<?php echo $nft[0]; ?>" class="img-fluid rounded">
        </div>
        <div class="col-md-7">
          <h2><?php echo $nft[0]; ?></h2>
          <p><strong>Brand:</strong> <?php echo $nft[2]; ?></p>
          <p><strong>Rarity:</strong> <?php echo $nft[4]; ?></p>
          <p><strong>Description:</strong> <?php echo $nft[3]; ?></p>
          <p><strong>Specifications:</strong> <?php echo $nft[6]; ?></p>
          <h3 class="text-success mt-3"><?php echo $nft[1]; ?></h3>
          <div class="mt-4">
            <a href="index.php" class="btn btn-outline-info btn-back">⬅ Back</a>
            <button class="btn btn-success btn-buy">Buy Now</button>
            <button class="btn btn-warning btn-cart">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
