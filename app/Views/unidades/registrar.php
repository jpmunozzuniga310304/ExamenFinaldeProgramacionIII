<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo ?></h1>
           
            <div class="card mb-4">

                <div class="card-body">
                <?php $validation = session('validation'); ?>

                    <form action="<?php echo base_url(); ?>unidades/guardar" autocomplete="off" method="POST">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Kilogramos" 
                                    value="<?php echo old('nombre');?>" autofocus>
                                    <?php if($validation && $validation->hasError('nombre')):?>
                                    <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                    <br>   
                                </div>
                                <div class="col-6 col-lg-6">
                                    <label for="siglas">Siglas:</label>
                                    <input class="form-control" type="text" id="siglas" name="siglas" placeholder="KG" 
                                    value="<?php echo old('siglas');?>" >
                                    <?php if($validation && $validation->hasError('siglas')):?>
                                    <span class="text-danger"><?= $validation->getError('siglas'); ?></span>
                                    <?php endif; ?>
                                    <br>   
                                </div>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-success">Registrar</button>
                        <a href="<?php echo base_url(); ?>unidades" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>