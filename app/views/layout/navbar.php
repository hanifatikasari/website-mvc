<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">

        <a class="nav-link active" href="index.php?action=home">Home</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <!-- MENU KIRI -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

            
                <li class="nav-item">
                <a class="nav-link" href="index.php?action=produk">produk</a>
                </li>    

                <li class="nav-item">
                <a class="nav-link" href="index.php?action=kasir">kasir</a>
                </li>  

                <li class="nav-item">
                <a class="nav-link" href="index.php?action=penjualan">penjualan</a>
                </li> 

                <li class="nav-item">
                <a class="nav-link" href="index.php?action=laporan_penjualan">
                    Laporan Penjualan
                </a>
                </li>


            </ul>

         
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

               <?php if (!empty($_SESSION['logged_in'])): ?>

                <li class="nav-item">
                    <span class="nav-link fw-bold text-primary disabled">
                        <?= $_SESSION['nama_kasir']; ?> 
                        (<?= ucfirst($_SESSION['role']); ?>)
                    </span>
                </li>

                <li class="nav-item">
                    <a href="index.php?action=logout" class="nav-link text-danger fw-bold">Logout</a>
                </li>

                <?php endif; ?>



            </ul>

        </div>
    </div>
</nav>
<hr>
