<div class="modal fade" id="editarFuncionarioModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar funcionario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form1" @submit="actualizarFuncionario">
      <div class="modal-body">
          <h4 class="mb-4">Datos del funcionario</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Foto del funcionario</label>
                <img id='img-preview' class="sombra" v-if="f1_url" :src="f1_url" />
                <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                  <input type="file" id="upload" style="display: none" accept="image/*" @change="fileChange">
                  <button type="button" class="btn btn-secondary" onClick="document.getElementById('upload').click()">Buscar...</button>
                  <button type="button" class="btn btn-dark" @click="resetPhoto(f1_url_old)">Restablecer</button>
                </div>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Documento *</label>
                <input type="number" min="0" class="form-control" v-model="f1_doc" required>
              </div>
              <div class="form-group">
                <label>Nombres *</label>
                <input type="text" class="form-control" v-model="f1_nom" required>
              </div>
              <div class="form-group">
                <label>Apellidos *</label>
                <input type="text" class="form-control" v-model="f1_ape" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
            <div class="form-group">
                <label>Telefono *</label>
                <input type="number" min="0" class="form-control" v-model="f1_tel" required>
              </div>
              <div class="form-group">
                <label>Celular *</label>
                <input type="number" min="0" class="form-control" v-model="f1_cel" required>
              </div>
              <div class="form-group">
                <label>Correo electrónico *</label>
                <input type="email" class="form-control" v-model="f1_cor" required>
              </div>
              <div class="form-group">
                <label>Direccion *</label>
                <input type="text" class="form-control" v-model="f1_dir" required>
              </div>
              <div class="form-group">
                <label>Perfil profesional *</label>
                <textarea class="form-control" maxlength="1000" rows="4" v-model="f1_per"></textarea>
              </div> 
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>EPS *</label>
                <select class="form-control" v-model="f1_eps">
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_eps" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Cargo *</label>
                <select class="form-control" v-model="f1_car">
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_cargos" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Logros *</label>
                <textarea class="form-control" maxlength="1000" rows="4" v-model="f1_log"></textarea>
              </div> 
              <div class="form-group">
                <label>Acceso al sistema *</label>
                <select class="form-control" v-model="f1_acc" required>
                  <option value="">-- Seleccione --</option>
                  <option value="1" @click="alerts[0] = true">Habilitado</option>
                  <option value="0">Deshabilitado</option>
                </select>
              </div>
              <div class="form-group" v-if="f1_acc==1">
                <label>Rol *</label>
                <select class="form-control" v-model="f1_rol" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_roles" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Sedes *</label>
                <div id="f1_sedes">
                  <div class="form-check" v-for="item in sedes_global">
                    <input class="form-check-input" type="checkbox" v-model="item.checked" v-bind:id="item.id">
                    <label class="form-check-label" for="flexCheckDefault">
                      {{item.nom}}
                    </label>
                  </div>
                </div>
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