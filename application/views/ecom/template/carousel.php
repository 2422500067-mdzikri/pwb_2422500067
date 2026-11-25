<div class="container mb-3 mt-3">
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
            <div class="carousel-item active">
                <img src="<?= base_url('assets/running-shoe-371625_640.jpg'); ?>" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80';" 
                     class="d-block w-100" alt="Shoes" style="height: 400px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block text-start bg-dark bg-opacity-50 p-3 rounded">
                    <h5>Shoes</h5>
                    <p>Men's stylish shoes for every occasion.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>