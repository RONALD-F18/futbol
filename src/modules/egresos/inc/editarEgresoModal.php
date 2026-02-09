<div class="modal fade" id="editarEgresoModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar egreso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form1" @submit="actualizarEgreso">
      <div class="modal-body">
          <h4 class="mb-4">Datos del egreso</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Fecha *</label>
                <input type="date" min="0" class="form-control" v-model="f1_fec" required>
              </div>
              <div class="form-group">
                <label>Tipo *</label>
                <select class="form-control" v-model="f1_tip" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_tipo" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Recibo *</label>
                <input type="text" class="form-control" v-model="f1_rec" required>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Descripción *</label>
                <input type="text" min="0" class="form-control" v-model="f1_des" required>
              </div>
              <div class="form-group">
                <label>Gasto *</label>
                <input type="number" class="form-control" step="0.01" v-model="f1_gas" required>
              </div>
              <div class="form-group">
                <label>Cuenta *</label>
                    <select class="form-control" v-model="f1_cue" required>
                      <option value="">-- Seleccione un tipo de egreso --</option>
                      <option v-for="item in cuentas" v-if="item.tip==f1_tip" v-bind:value="item.id">{{item.cod}} - {{item.nom}}</option>
                  </select>
              </div>
              <div class="form-group">
                  <label>Sede *</label>
                  <select class="form-control" v-model="f1_sed" required>
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                  </select>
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
