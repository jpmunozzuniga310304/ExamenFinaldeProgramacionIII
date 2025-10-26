<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Error de Acceso</h1>

            <div class="card mb-4">

                <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-lg-12">                    
                                <?php if(session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger">
                                    <?= session()->getFlashdata('error'); ?>
                                    </div>                  
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            Ocurrio un Error Inesperado
                                    </div> 
                                    <?php endif; ?>

                            </div>
                        </div>                 
   
                </div>
            </div>
        </div>
    </main>