<div class="modal" id="editarTestModal" data-parent-modal="#editarEvaluacionModal" style="overflow-y: auto;">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Test</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form1" @submit="actualizarTest">
        <div class="modal-body">
          <h4 class="mb-4">Datos del test</h4>
          <div class="row">
            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>FORMADOR *</label>
                <select class="form-control" v-model="f2_for" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_entrenadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>JUGADOR *</label>
                <select class="form-control" v-model="f2_jug" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_jugadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>FECHA *</label>
                <input type="date" min="0" class="form-control" v-model="f2_fec" required>
              </div>
              <div class="form-group">
                <label>CATEGORÍA *</label>
                <select class="form-control" v-model="f2_cat" required>
                  <option value="">-- Seleccione --</option>
                  <option v-for="item in list_categorias" v-bind:value="item.id">{{item.nom}}</option>
                </select>
              </div>
              <div class="form-group">
                <label>PAR-Q *</label>
                <select class="form-control" v-model="f2_parq" required>
                  <option value="">-- Seleccione --</option>
                  <option value="0">No</option>
                  <option value="1">Si</option>
                </select>
              </div>
              <div class="form-group">
                <label>EDAD (Años) *</label>
                <input type="number" min="0" class="form-control" v-model="f2_eda" required>
              </div>
              <div class="form-group">
                <label>PESO (Kg) *</label>
                <input type="number" min="0" class="form-control" v-model="f2_pes" required>
              </div>
              <div class="form-group">
                <label>F.C.R. *</label>
                <input type="text" class="form-control" v-model="f2_fcr" required>
              </div>
            </div>

            <div class="col-xs-12 col-sm-6">
              <div class="form-group">
                <label>TALLA (Cm) *</label>
                <input type="number" min="0" class="form-control" v-model="f2_tal" required>
              </div>
              <div class="form-group">
                <label>IMC *</label>
                <input type="text" class="form-control" v-model="f2_imc" required>
              </div>
              <div class="form-group">
                <label>PESO IDEAL (Kg) *</label>
                <input type="number" min="0" class="form-control" v-model="f2_pesi" required>
              </div>
              <div class="form-group">
                <label>CLASIFICACIÓN *</label>
                <input type="text" class="form-control" v-model="f2_cla" required>
              </div>
              <div class="form-group">
                <label>PERIMETRO CINTURA (Cm) TOMA 1 *</label>
                <input type="text" class="form-control" v-model="f2_tom1" required>
              </div>
              <div class="form-group">
                <label>PERIMETRO CINTURA (Cm) TOMA 2 *</label>
                <input type="text" class="form-control" v-model="f2_tom2" required>
              </div>
              <div class="form-group">
                <label>PERIMETRO CINTURA (Cm) MEDIA *</label>
                <input type="text" class="form-control" v-model="f2_med" required>
              </div>
              <div class="form-group">
                <label>F.C.M. *</label>
                <table class="table table-sm table-bordered">
                  <tbody>
                    <tr>
                      <td style="min-width: 80px;">{{genero}}</td>
                      <td>
                        <input type="number" v-model="f2_fcm" class="form-control" style="border: none;" min="0" placeholder="Valor" required>
                      </td>
                      <td class="text-center">=</td>
                      <td>{{gen_val - f2_fcm}}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="container">
              <h4>TEST FISICOS DÍA 1</h4>
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead>
                    <tr>
                      <th rowspan="2">CAPACIDAD FISICA</th>
                      <th rowspan="2">TEST</th>
                      <th colspan="2">RESULTADOS</th>
                    </tr>
                    <tr>
                      <th>TOMA 1</th>
                      <th>TOMA 2</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>EQUILIBRIO</td>
                      <td>En forma de "T" o balanza</td>
                      <td><input type="text" class="form-control" v-model="f2_equ_t1" placeholder="Puntos"></td>
                      <td><input type="text" class="form-control" v-model="f2_equ_t2" placeholder="Puntos"></td>
                    </tr>
                    <tr>
                      <td>VELOCIDAD</td>
                      <td>Velocidad agilidad 4x10m</td>
                      <td><input type="text" class="form-control" v-model="f2_vel1_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f2_vel1_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>VELOCIDAD</td>
                      <td>Velocidad 30 mt.</td>
                      <td><input type="text" class="form-control" v-model="f2_vel2_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f2_vel2_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>AGILIDAD</td>
                      <td>Test de illinois</td>
                      <td><input type="text" class="form-control" v-model="f2_agi_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f2_agi_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>FUERZA</td>
                      <td>Abdominales 30"</td>
                      <td><input type="text" class="form-control" v-model="f2_fue_t1" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>RESISTENCIA AEROBICA</td>
                      <td>Ida y vuelta de 20 m (Legger)</td>
                      <td><input type="text" class="form-control" v-model="f2_res1_niv" placeholder="Nivel"></td>
                      <td><input type="text" class="form-control" v-model="f2_res1_seg" placeholder="Seg. (opcional)"></td>
                    </tr>
                    <tr>
                      <td rowspan="2">RESISTENCIA AEROBICA</td>
                      <td rowspan="2">Test de Ruffier</td>
                      <td><input type="text" class="form-control" v-model="f2_res2_ppm1" placeholder="PPM. (P1)"></td>
                      <td><input type="text" class="form-control" v-model="f2_res2_ppm2" placeholder="PPM. (P2)"></td>
                    </tr>
                    <tr>
                      <td>
                        (P0 + P1 + P2 - 200) / 10 =
                      </td>
                      <td><input type="text" class="form-control" v-model="f2_res2_calc" placeholder="______"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <h4>TEST FISICOS DÍA 2</h4>
              <div class="table-responsive">
                <table class="table table-bordered table-sm">
                  <thead>
                    <tr>
                      <th rowspan="2">CAPACIDAD FISICA</th>
                      <th rowspan="2">TEST</th>
                      <th colspan="2">RESULTADOS</th>
                    </tr>
                    <tr>
                      <th>TOMA 1</th>
                      <th>TOMA 2</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>EQUILIBRIO</td>
                      <td>Estatico: Flamenco</td>
                      <td><input type="text" class="form-control" v-model="f22_equ" placeholder="Intentos"></td>
                    </tr>
                    <tr>
                      <td>VELOCIDAD</td>
                      <td>10X5 mt.</td>
                      <td><input type="text" class="form-control" v-model="f22_vel_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f22_vel_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>FLEXIBILIDAD</td>
                      <td>Wells</td>
                      <td><input type="text" class="form-control" v-model="f22_fle_t1" placeholder="Cm."></td>
                      <td><input type="text" class="form-control" v-model="f22_fle_t2" placeholder="Cm."></td>
                    </tr>
                    <tr>
                      <td>FUERZA</td>
                      <td>Flex. Brazos 30"</td>
                      <td><input type="text" class="form-control" v-model="f22_fue1_t1" placeholder=""></td>
                      <td><input type="text" class="form-control" v-model="f22_fue1_t2" placeholder=""></td>
                    </tr>
                    <tr>
                      <td>RESISTENCIA AEROBICA</td>
                      <td>Salto de longitud a pies juntos</td>
                      <td><input type="text" class="form-control" v-model="f22_fue2_t1" placeholder="Cm."></td>
                      <td><input type="text" class="form-control" v-model="f22_fue2_t2" placeholder="Cm."></td>
                    </tr>
                    <tr>
                      <td rowspan="4">RESISTENCIA AEROBICA</td>
                      <td rowspan="4">Test de Sprint Bangsbo</td>
                      <td><input type="text" class="form-control" v-model="f22_res1_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f22_res1_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td><input type="text" class="form-control" v-model="f22_res2_t1" placeholder="Seg."></td>
                      <td><input type="text" class="form-control" v-model="f22_res2_t2" placeholder="Seg."></td>
                    </tr>
                    <td><input type="text" class="form-control" v-model="f22_res3_t1" placeholder="Seg."></td>
                    <td><input type="text" class="form-control" v-model="f22_res3_t2" placeholder="Seg."></td>
                    </tr>
                    <td><input type="text" class="form-control" v-model="f22_res4_t1" placeholder="Seg."></td>
                    <td><input type="text" class="form-control" v-model="f22_res4_t2" placeholder="Seg."></td>
                    </tr>
                    <tr>
                      <td>RESISTENCIA ANAEROBICA</td>
                      <td>Test de Burpees</td>
                      <td><input type="text" class="form-control" v-model="f22_ana_t1" placeholder=""></td>
                      <td><input type="text" class="form-control" v-model="f22_ana_t2" placeholder=""></td>
                    </tr>
                    <tr>
                      <td>RESISTENCIA AEROBICA</td>
                      <td>Test de Cooper</td>
                      <td><input type="text" class="form-control" v-model="f22_aer" placeholder="mt."></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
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