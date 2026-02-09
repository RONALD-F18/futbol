<div class="modal fade" id="nuevoInformeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo informe</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form1" @submit="guardarInforme">
                <div class="modal-body">
                    <h4 class="mb-4">Datos del entrenamiento</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Categoria</label>
                                <select class="form-control" v-model="f1_cat" required>
                                    <option value="">-- Seleccione --</option>
                                    <option v-for="item in list_categorias" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="form-group col-6">
                                    <label>Fecha</label>
                                    <input type="date" class="form-control" v-model="f1_fec" required>
                                </div>
                                <div class="form-group col-6">
                                    <label>Semana</label>
                                    <input type="number" class="form-control" v-model="f1_sem" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="row">
                                <div class="form-group col-4">
                                    <label>Ficha</label>
                                    <input type="number" class="form-control" v-model="f1_fic" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Ciclo</label>
                                    <input type="number" class="form-control" v-model="f1_cic" required>
                                </div>
                                <div class="form-group col-4">
                                    <label>Periodo</label>
                                    <input type="number" class="form-control" v-model="f1_per" required>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="form-group">
                        <label>Objetivo preferente</label>
                        <textarea class="form-control" rows="3" maxlength="500" v-model="f1_obj"></textarea>
                    </div>
                    <h5><b>Fase inicial</b></h5>
                    <div class="form-group">
                        <label>Actividad</label>
                        <textarea class="form-control" rows="5" maxlength="500" v-model="f1_componentes[0].des" required></textarea>
                    </div>
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Tiempo (minutos)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[0].tie" required>
                        </div>
                        <div class="form-group col-6">
                            <label>Porcentaje (1 de 3)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[0].por" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Gráfico o video URL</label>
                        <input type="text" class="form-control" v-model="f1_componentes[0].url">
                    </div>
                    <!--new
                    <div class="form-group">
                        <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                  <input type="file" id="upload" style="display: none" accept="image/*" @change="onFileChange">
                  <button type="button" class="btn btn-secondary" onClick="document.getElementById('upload').click()">Buscar...</button>
                  <button type="button" class="btn btn-dark" @click="restablecer('')">Restablecer</button>
                </div>
                    </div>
                    new-->
                    <h5><b>Fase central</b></h5>
                    <div class="form-group">
                        <label>Actividad</label>
                        <textarea class="form-control" rows="5" maxlength="500" v-model="f1_componentes[1].des" required></textarea>
                    </div>
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Tiempo (minutos)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[1].tie" required>
                        </div>
                        <div class="form-group col-6">
                            <label>Porcentaje (1 de 3)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[1].por" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Gráfico o video URL</label>
                        <input type="text" class="form-control" v-model="f1_componentes[1].url">
                    </div>
                    <h5><b>Fase final</b></h5>
                    <div class="form-group">
                        <label>Actividad</label>
                        <textarea class="form-control" rows="5" maxlength="500" v-model="f1_componentes[2].des" required></textarea>
                    </div>
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Tiempo (minutos)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[2].tie" required>
                        </div>
                        <div class="form-group col-6">
                            <label>Porcentaje (1 de 3)</label>
                            <input type="number" class="form-control" v-model="f1_componentes[2].por" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Gráfico o video URL</label>
                        <input type="text" class="form-control" v-model="f1_componentes[2].url">
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>Observaciones</label>
                        <textarea class="form-control" rows="5" v-model="f1_obs" placeholder="Observaciones sobre el entrenamiento..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Materiales</label>
                        <textarea class="form-control" rows="5" placeholder="10 conos, 10 balones etc..." v-model="f1_materiales"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Archivo adjunto 1 (Max 8Mb)</label>
                        <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                        <input type="file" id="upload" @change="onFileChange">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Archivo adjunto 2 (Max 8Mb)</label>
                        <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                        <input type="file" id="upload2" @change="onFileChange2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" v-bind:disabled="btn == true">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>