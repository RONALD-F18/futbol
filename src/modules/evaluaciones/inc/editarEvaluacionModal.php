<div class="modal fade" id="editarEvaluacionModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar evaluación</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form1" @submit="actualizarEvaluacion">
        <div class="modal-body">
          <h4 class="mb-4">Datos de la evaluación</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Formador *</label>
                <select class="form-control" v-model="f1_ent" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_entrenadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Jugador *</label>
                <select class="form-control" v-model="f1_jug" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_jugadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Fecha *</label>
                <input type="date" min="0" class="form-control" v-model="f1_fec" required>
              </div>
              <div class="form-group">
                <label>Sede de formación *</label>
                <select class="form-control" v-model="f1_sed_glo" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Sede de entrenamiento *</label>
                <select class="form-control" v-model="f1_sed" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_sedes" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
            </div>

            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>Módulo *</label>
                <input type="number" min="0" class="form-control" v-model="f1_mod" required>
              </div>
              <div class="form-group">
                <label>Trimestre *</label>
                <select class="form-control num-rom" v-model="f1_per" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_periodos" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Objetivo formativo del trimestre *</label>
                <textarea class="form-control" cols="30" rows="5" maxlength="500" v-model="f1_obj"></textarea>
              </div>
            </div>
          </div>
          <h4 class="mb-4">Datos de la evaluación</h4>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>COMPONENTE</th>
                  <th>INDICADOR</th>
                  <th>DESEMPEÑO</th>
                  <th>RECOMENDACIÓN</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="middle">COGNITIVO</th>
                  <td>
                    <select class="form-control" v-model="f1_e11">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==1">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e12">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e13"></textarea>
                  </td>
                </tr>
                <tr>
                  <th class="middle">CONDICIONAL</th>
                  <td>
                    <select class="form-control" v-model="f1_e21">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==2">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e22">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e23"></textarea>
                  </td>
                </tr>
                <tr>
                  <th class="middle">COORDINATIVO</th>
                  <td>
                    <select class="form-control" v-model="f1_e31">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==3">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e32">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e33"></textarea>
                  </td>
                </tr>
                <tr>
                  <th class="middle">EMOCIONAL</th>
                  <td>
                    <select class="form-control" v-model="f1_e41">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==4">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e42">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e43"></textarea>
                  </td>
                </tr>
                <tr>
                  <th class="middle">SOCIO AFECTIVO</th>
                  <td>
                    <select class="form-control" v-model="f1_e51">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==5">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e52">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e53"></textarea>
                  </td>
                </tr>
                <tr>
                  <th class="middle">COMPLEMENTARIO</th>
                  <td>
                    <select class="form-control" v-model="f1_e61">
                      <option value="">-- Seleccione --</option>
                      <option v-for="item in list_indicadores" v-bind:value="item.id" v-if="item.com==6">{{item.nom}}</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" v-model="f1_e62">
                      <option value="">-- Seleccione --</option>
                      <option value="1">1. Bajo</option>
                      <option value="2">2. Basico</option>
                      <option value="3">3. Alto</option>
                      <option value="4">4. Superior</option>
                    </select>
                  </td>
                  <td>
                    <textarea class="form-control" maxlength="250" cols="40" v-model="f1_e63"></textarea>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <h4 class="mb-4">Evaluación fisioterapia</h4>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>ITEM</th>
                  <th>REGISTRO</th>
                  <th>DESCRIPCIÓN</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>TALLA</td>
                  <td><input type="text" class="form-control" v-model="f1_tal1"></td>
                  <td><input type="text" class="form-control" v-model="f1_tal2"></td>
                </tr>
                <tr>
                  <td>PESO</td>
                  <td><input type="text" class="form-control" v-model="f1_pes1"></td>
                  <td><input type="text" class="form-control" v-model="f1_pes2"></td>
                </tr>
                <tr>
                  <td>IMC</td>
                  <td><input type="text" class="form-control" v-model="f1_imc1"></td>
                  <td><input type="text" class="form-control" v-model="f1_imc2"></td>
                </tr>
                <tr>
                  <td>TEST DE FLEXIBILIDAD</td>
                  <td><input type="text" class="form-control" v-model="f1_tes1"></td>
                  <td><input type="text" class="form-control" v-model="f1_tes2"></td>
                </tr>
              </tbody>
            </table>
          </div>
          <h4 class="mb-4">Evaluación académica</h4>
          <div class="form-group">
            <label for="exampleInputEmail1">Puesto académico</label>
            <input type="number" class="form-control" min="0" v-model="f1_pue">
          </div>
          <hr>
          <div class="form-group">
            <label>RECOMENDACIÓN</label>
            <textarea class="form-control" cols="30" rows="3" maxlength="500" v-model="f1_rec"></textarea>
          </div>
          <div class="form-group">
            <label>OBSERVACIONES</label>
            <textarea class="form-control" cols="30" rows="3" maxlength="500" v-model="f1_obs"></textarea>
          </div>
          <!--<div class="form-group" v-if="url!=_host&&url!=''">
            <label>Archivo cargado 1</label>
            <a v-bind:href="url" target="_blank">Abrir archivo</a>
            <a href="#" @click="eliminarArchivo(1)">Eliminar archivo</a>
          </div>
          <div class="form-group" v-if="url2!=_host&&url2!=''">
            <label>Archivo cargado 2</label>
            <a v-bind:href="url2" target="_blank">Abrir archivo</a>
            <a href="#" @click="eliminarArchivo(2)">Eliminar archivo</a>
          </div>
          <div class="form-group">
            <label>Remplazar archivo adjunto 1 (Max 8Mb)</label>
            <div class="btn-group btn-dual" role="group" aria-label="Basic example">
              <input type="file" id="upload" ref="fileInput" @change="onFileChange">
            </div>
          </div>
          <div class="form-group">
            <label>Remplazar archivo adjunto 2 (Max 8Mb)</label>
            <div class="btn-group btn-dual" role="group" aria-label="Basic example">
              <input type="file" id="upload2" ref="fileInput2" @change="onFileChange2">
            </div>
          </div>
          -->
          <!-- Toolbar -->
          <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
              <button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoTestModal" data-placement="top" title="Nuevo" @click="resetForm2()"><i class="fas fa-plus"></i></button>
              <div class="toolbar-info">{{tab_test.length}} {{toolbarInfo2}}</div>
            </div>
          </div>
          <div class="table-resposive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Fecha del test</th>
                  <th class="col-btn"></th>
                  <th class="col-btn"></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in tab_test">
                  <td>{{item.id}}</td>
                  <td>{{item.fec}}</td>
                  <td><button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarTestModal" @click="buscarTest(item.id)"><span class="fa fa-edit"></span></button></td>
                  <td><button type="button" class="btn btn-danger btn-sm" @click="eliminarTest(item.id)"><span class="fa fa-trash"></span></button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" v-bind:disabled="btn">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>