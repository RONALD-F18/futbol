<div class="modal fade" id="nuevoRegistroModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo registro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form1" @submit="guardarRegistros">
                <div class="modal-body">

                    <h4 class="mb-4">Datos del registro</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Nombre *</label>
                                <input type="text" class="form-control" v-model="i1" required>
                            </div>
                            <div class="form-group" v-if="code!=''">
                                    <label>{{code}} *</label>
                                    <input type="text" class="form-control" v-model="i2" required>
                                </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group" v-if="group!=''">
                                    <label>{{group}} *</label>
                                    <select class="form-control" v-model="i3" required>
                                        <option value="">-- Seleccione --</option>
                                        <option v-for="item in list" v-bind:value="item.id">{{item.nom}}</option>
                                    </select>
                                </div>
                                <div class="form-group" v-if="tag!=''">
                                    <label>{{tag}} *</label>
                                    <input type="text" class="form-control" v-model="i2" required>
                                </div>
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
