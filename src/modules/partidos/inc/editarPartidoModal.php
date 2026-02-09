<div class="modal fade" id="editarPartidoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar partido</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form1" @submit="actualizarPartido">
                <div class="modal-body">
                    <h4 class="mb-4">Datos del partido</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Fecha *</label>
                                <input type="date" class="form-control" v-model="f1_fec" required>
                            </div>
                            <div class="form-group">
                                <label>Hora *</label>
                                <input type="time" class="form-control" v-model="f1_hor" required>
                            </div>
                            <div class="form-group">
                                <label>Duración (min) *</label>
                                <input type="number" min="0" class="form-control" v-model="f1_dur" required>
                            </div>
                            <div class="form-group">
                                <label>Lugar *</label>
                                <input type="text" class="form-control" v-model="f1_lug" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Sede *</label>
                                <select class="form-control" v-model="f1_sed" @change="cargarJugadores()" required>
                                    <option value="">-- Seleccione --</option>
                                    <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Categoría *</label>
                                <select class="form-control" v-model="f1_cat" @change="cargarJugadores()" required>
                                    <option value="">-- Seleccione --</option>
                                    <option v-for="item in list_categorias" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Versus *</label>
                                <input type="text" class="form-control" v-model="f1_vs" required>
                            </div>
                            <div class="form-group">
                                <label>Caracter *</label>
                                <select class="form-control" v-model="f1_car" required>
                                    <option value="">-- Seleccione --</option>
                                    <option v-for="item in list_caracteres" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Sistema de juego *</label>
                                <select class="form-control" v-model="f1_sis" required>
                                    <option value="">-- Seleccione --</option>
                                    <option v-for="item in list_sistemas" v-bind:value="item.id">{{item.nom}}</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label>Goles equipo *</label>
                                <input type="number" min="0" class="form-control" v-model="f1_loc" required>
                            </div>
                            <div class="form-group">
                                <label>Goles contrario *</label>
                                <input type="number" min="0" class="form-control" v-model="f1_vis" required>
                            </div>
                            <div class="form-group">
                                <label>Nombre del juez *</label>
                                <input type="text" class="form-control" v-model="f1_jue" required>
                            </div>
                            <div class="form-group">
                                <label>Observaciones *</label>
                                <textarea class="form-control" maxlength="500" rows="4" v-model="f1_obs"></textarea>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <img v-if="sistemaImg!=null" v-bind:src="_host+'www/img/sistemas/'+sistemaImg+'.png'" class="img-sistema">
                        </div>
                    </div>
                    <h4 class="mb-4">Datos de los jugadores</h4>

                    <div class="container">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th class="col-btn">N°</th>
                                        <th>Titulares</th>
                                        <th class="col-btn">G</th>
                                        <th class="col-btn">TA</th>
                                        <th class="col-btn">TR</th>
                                        <th>Jugó</th>
                                        <th class="col-btn">Min.</th>
                                        <th>Evaluación</th>
                                        <th class="col-btn"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for='(x,i) in 11'>
                                        <td> {{numero(i)}}</td>
                                        <td>
                                            <select v-model='titulares[i].id' v-bind:disabled="titulares[i].id!=''">
                                                <option value=""></option>
                                                <option v-for='item in list_jugadores' v-bind:value='item.id'>{{item.nom}} {{item.ape}}</option>
                                            </select>
                                        </td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='titulares[i].g'> </td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='titulares[i].ta'></td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='titulares[i].tr'></td>
                                        <td>
                                            <select v-model='titulares[i].jug' disabled>
                                                <option value="1" selected>Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </td>
                                        <td><input class="col-btn" type="number" min="0" v-model="titulares[i].min"></td>
                                        <td><input type="text" v-model="titulares[i].eva">
                                        <td><button type="button" class="btn btn-danger btn-sm" v-bind:disabled="titulares[i].id==''" @click="eliminarPartidoJugador(titulares[i].id, i, 1)"><span class="fa fa-trash"></span></button></td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th class="col-btn">N°</th>
                                        <th>Suplentes</th>
                                        <th class="col-btn">G</th>
                                        <th class="col-btn">TA</th>
                                        <th class="col-btn">TR</th>
                                        <th>Jugó</th>
                                        <th>Min.</th>
                                        <th>Evaluación</th>
                                        <th class="col-btn"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for='(x,i) in 10'>
                                        <td> {{numero2(i)}}</td>
                                        <td>
                                            <select v-model='suplentes[i].id' v-bind:disabled="suplentes[i].id!=''">
                                                <option value=""></option>
                                                <option v-for='item in list_jugadores' v-bind:value='item.id'>{{item.nom}} {{item.ape}}</option>
                                            </select>
                                        </td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='suplentes[i].g'> </td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='suplentes[i].ta'></td>
                                        <td> <input class="col-btn" type="number" min="0" v-model='suplentes[i].tr'></td>
                                        <td>
                                            <select v-model='suplentes[i].jug'>
                                                <option value="1">Sí</option>
                                                <option value="0">No</option>
                                            </select>
                                        </td>
                                        <td><input class="col-btn" type="number" min="0" v-model="suplentes[i].min"></td>
                                        <td><input type="text" v-model="suplentes[i].eva"></td>
                                        <td><button type="button" class="btn btn-danger btn-sm" v-bind:disabled="suplentes[i].id==''" @click="eliminarPartidoJugador(suplentes[i].id, i, 0)"><span class="fa fa-trash"></span></button></td>
                                    </tr>
                                </tbody>
                            </table>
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