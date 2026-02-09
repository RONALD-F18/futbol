<div class="modal fade" id="nuevoCobroModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo cobro mensual</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form1" @submit="guardarCobro">
                <div class="modal-body">

                    <h4 class="mb-4">Datos del cobro</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Año *</label>
                                <select class="form-control" v-model="f1_año">
                                    <option v-for="item in list_años" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Mes *</label>
                                <select class="form-control" v-model="f1_mes">
                                    <option v-for="item in list_meses" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="container">
                            <p class="gris">Después de crear un cobro mensual, automáticamente se añadirán los jugadores que hayan sido inscritos en este mes y los meses anteriores. Solo podrá crear un único cobro por mes y por año.</p>
                        </div>  
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>