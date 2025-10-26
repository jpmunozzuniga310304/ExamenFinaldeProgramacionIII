<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?></h1>


            <div class="card mb-4">

                <div class="card-body">
                    <form action="<?php echo base_url(); ?>unidades/modificar" autocomplete="off" method="POST">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-6 col-lg-6">
                                <label for="nombre">Nombre:</label>
                                <input class="form-control" type="text" id="nombre" name="nombre" 
                                value="<?php echo $datos['nombre']; ?>" autofocus require>
                                <br>
                            </div>
                            <div class="col-6 col-lg-6">
                                <label for="siglas">Siglas:</label>
                                <input class="form-control" type="text" id="siglas" name="siglas" 
                                value="<?php echo $datos['siglas']; ?>" require>
                                <br>
                            </div>          
                        </div>
                        <input type="hidden" id="id" name="id" value="<?php echo $datos['id']; ?>">
                        </div>
                        <button type="submit" class="btn btn-success">Actualizar</button>
                        <a href="<?php echo base_url(); ?>unidades" class="btn btn-danger">Cancelar</a>
                        </form>
   
                </div>
            </div>
        </div>
    </main>