<div class="sidebar">
  <div class="brand">TOKO DZIKRI</div>
  <div class="profile">
    <i class="fas fa-user"></i> Muhammad Dzikri
  </div>
  
  <a href="<?php echo site_url('administrator/dashboard'); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

  <div style="padding:0 10px;">
    <a href="#" data-bs-toggle="collapse" data-bs-target="#masterMenu" style="background:#0d6efd; color:white;">
      <i class="fas fa-database"></i> Master <i class="fas fa-angle-down float-end mt-1"></i>
    </a>
    <div class="collapse show" id="masterMenu" style="background:#343a40; border-radius:5px; margin-top:5px;">
      <a href="<?php echo site_url('administrator/kategori'); ?>" style="margin-left:20px;"><i class="far fa-circle"></i> Kategori</a>
      <a href="<?php echo site_url('administrator/Ekspedisi'); ?>" style="margin-left:20px;"><i class="far fa-circle"></i> Ekspedisi</a>
       <a href="<?php echo site_url('administrator/produk'); ?>" style="margin-left:20px;"><i class="far fa-circle"></i> Produk</a>
      
    </div>
  </div>

  <a href="<?php echo site_url('administrator/login/logout'); ?>" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>


<div class="content">