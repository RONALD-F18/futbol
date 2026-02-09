<div class="modal fade" id="editarJugadorModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Jugador</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form1" @submit="actualizarJugador">
      <div class="modal-body">
        
          <h4 class="mb-4">Datos del jugador</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Foto del jugador</label>
                <img id='img-preview' class="sombra" v-if="f1_url" :src="f1_url" />
                <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                  <input type="file" id="upload" style="display: none" accept="image/*" @change="onFileChange">
                  <button type="button" class="btn btn-secondary" onClick="document.getElementById('upload').click()">Buscar...</button>
                  <button type="button" class="btn btn-dark" @click="restablecer(f1_url_old)">Restablecer</button>
                </div>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Tipo del documento *</label>
                <select class="form-control" v-model="f1_tdo" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in tipdoc" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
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
                <label>Fecha de nacimiento *</label>
                <input type="date" class="form-control" v-model="f1_nac" required>
              </div>
              <div class="form-group">
                <label>Direccion *</label>
                <input type="text" class="form-control" v-model="f1_dir" required>
              </div>
              <div class="form-group">
                <label>Grupo Sanguíneo *</label>
                <select class="form-control" v-model="f1_rh" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in rh" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Genero *</label>
                <select class="form-control" v-model="f1_gen" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in genero" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Correo electronico *</label>
                <input type="email" class="form-control" v-model="f1_cor" required>
              </div>
              <div class="form-group">
                <label>Telefono de contacto *</label>
                <input type="text" class="form-control" v-model="f1_tel" required>
              </div>
              <div class="form-group">
                <label>Colegio *</label>
                <input type="text" class="form-control" v-model="f1_col" required>
              </div>
              <div class="form-group">
                <label>Grado *</label>
                <input type="number" class="form-control" v-model="f1_gra" required>
              </div>
              <div class="form-group">
                <label>Jornada Escolar *</label>
                <input type="text" class="form-control" v-model="f1_jorEsc" required>
              </div>
              <div class="form-group">
                <label>EPS * <a href="#" @click="crearEps">Agregar otra</a></label>
                <select class="form-control" v-model="f1_eps" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in eps" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Grupo *</label>
                <select class="form-control" v-model="f1_gru" required>
                  <option value="">-- Seleccione --</option>
                  <option value="0">Inscritos</option>
                  <option value="1">Matriculados</option>    
                </select>              
              </div>
              <div class="form-group">
                <label>Fecha de ingreso *</label>
                <input type="date" class="form-control" v-model="f1_ing" required>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Peso (Kg) *</label>
                <input type="text" class="form-control" v-model="f1_pes" required>
              </div>
              <div class="form-group">
                <label>Altura (Cm) *</label>
                <input type="text" class="form-control" v-model="f1_alt" required>
              </div>
              <div class="form-group">
                <label>Talla del uniforme *</label>
                <input type="text" class="form-control" v-model="f1_tal" required>
              </div>
              <div class="form-group">
                <label>Categoria *</label>
                <select class="form-control" v-model="f1_cat" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in categorias" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Posicion *</label>
                <select class="form-control" v-model="f1_pos" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in posiciones" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Numero de camiseta *</label>
                <input type="number" class="form-control" v-model="f1_num" max="999" required>
              </div>
              <div class="form-group">
                <label>Perfil *</label>
                <select class="form-control" v-model="f1_per" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in perfiles" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Club anterior *</label>
                <input type="text" class="form-control" v-model="f1_clu" required>
              </div>
              <div class="form-group">
                <label>Estado deportivo *</label>
                <select class="form-control" v-model="f1_est" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in estados" v-bind:value="item.id">{{item.nom}}</option>
                  <option value="0">Indefinido</option>
                </select>
              </div>
              <div class="form-group">
                <label>Dias de entrenamiento *</label>
                <select class="form-control" v-model="f1_jor" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in jornadas" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Formador *</label>
                <select class="form-control" v-model="f1_ent" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in entrenadores" v-bind:value="item.id">{{item.nom}} {{item.ape}} ({{item.car}})</option>
                  <option value="0">Indefinido</option>
                </select>
              </div>
              <div class="form-group">
                <label>Clasificacion *</label>
                <select class="form-control" v-model="f1_cla" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in clasificacion" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Sede de formación *</label>
                <select class="form-control" v-model="f1_sed" required>
                  <option value="">-- Seleccione --</option>
                  <option value="0">Indefinido</option>
                  <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
            </div>
          </div>

          <h4 class="mb-4 mt-4">Acudiente 1</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Nombres *</label>
                <input type="text" class="form-control" v-model="f1_a1_nom" required>
              </div>
              <div class="form-group">
                <label>Apellidos *</label>
                <input type="text" class="form-control" v-model="f1_a1_ape" required>
              </div>
              <div class="form-group">
                <label>Parentesco *</label>
                <select class="form-control" v-model="f1_a1_par" required>
                <option value="">-- Seleccione --</option>
                  <option v-for="item in parentesco" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Empresa donde labora *</label>
                <input type="text" class="form-control" v-model="f1_a1_emp" required>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Telefono *</label>
                <input type="text" class="form-control" v-model="f1_a1_tel" required>
              </div>
              <div class="form-group">
                <label>Correo electronico</label>
                <input type="email" class="form-control" v-model="f1_a1_cor" required>
              </div>
              <div class="form-group">
                <label>Fecha de nacimiento</label>
                <input type="date" class="form-control" v-model="f1_a1_nac" required>
              </div>
              <div class="form-group">
                <label>Profesion *</label>
                <input type="text" class="form-control" v-model="f1_a1_pro" required>
              </div>
            </div>
          </div>

          <h4 class="mb-4 mt-4">Acudiente 2</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Nombres *</label>
                <input type="text" class="form-control" v-model="f1_a2_nom" required>
              </div>
              <div class="form-group">
                <label>Apellidos *</label>
                <input type="text" class="form-control" v-model="f1_a2_ape" required>
              </div>
              <div class="form-group">
                <label>Parentesco *</label>
                <select class="form-control" v-model="f1_a2_par" required>
                <option value="">-- Seleccione --</option>
                  <option v-for="item in parentesco" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Empresa donde labora *</label>
                <input type="text" class="form-control" v-model="f1_a2_emp" required>
              </div>
            </div>
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Telefono *</label>
                <input type="text" class="form-control" v-model="f1_a2_tel" required>
              </div>
              <div class="form-group">
                <label>Correo electronico *</label>
                <input type="email" class="form-control" v-model="f1_a2_cor" required>
              </div>
              <div class="form-group">
                <label>Fecha de nacimiento *</label>
                <input type="date" class="form-control" v-model="f1_a2_nac" required>
              </div>
              <div class="form-group">
                <label>Profesion *</label>
                <input type="text" class="form-control" v-model="f1_a2_pro" required>
              </div>
            </div>
          </div>

        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Actualizar</button>
      </div>
      </form>
    </div>
  </div>
</div>