<div class="modal fade" id="editarFacturaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cobro #{{f2_fac}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form1" @submit="guardarFactura" v-if="!loading">
                <div class="modal-body">
                    <div class="row gris">
                        <div class="col-xs-12 col-sm-6">
                            <p class="mb-0">Total actual: ${{price(total_old)}}
                                <br>Nuevo total: ${{price(total)}}
                                <br>Estado: <span v-bind:class="{ 'amarillo': estado=='Pendiente', 'verde': estado=='Pagado'  }">{{estado}}</span>
                                <br><label>Omitir cobro <input type="checkbox" v-model="f2_omitido"> </label> </p>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <p>Categoria: {{f2_cat}}
                                <br>Documento: {{f2_doc}}
                                <br>Nombres: {{f2_nom}}
                                <br>Sede de formación: {{f2_sede}}
                            </p>
                        </div>
                    </div>
                    <div class="toolbar" v-if="!f2_omitido">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-light" tooltip="tooltip" data-placement="top"
                                title="Agregar detalle" @click="agregar()"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="table-responsive" v-if="!f2_omitido">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th style="max-width: 50px;">Tipo</th>
                                    <th style="min-width: 100px;">Descripcion</th>
                                    <th>Cantidad</th>
                                    <th style="min-width: 90px;">Valor Unit</th>
                                    <th>Total</th>
                                    <th style="min-width: 50px;">Actualizado</th>
                                    <th style="min-width: 50px;">Estado</th>
                                    <th style="min-width: 50px;">Forma de P.</th>
                                    <th class="col-btn"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in f2_detalles_old">
                                <td>
                                        <select v-model="item.tip" class="tab-input" required>
                                            <option value="">-- Seleccione --</option>
                                            <option v-for="item in list_conceptos" v-bind:value="item.id">{{item.nom}} - {{item.cod}}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="tab-input" placeholder="Detalle..." v-model="item.des"
                                            required>
                                    </td>
                                    <td>
                                        <select class="tab-input" v-model="item.can" required>
                                            <option v-for="item in list_cantidades" v-bind:value="item.id">{{item.nom}}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" style="width: 100px;" class="tab-input" min="0" max="999999"
                                            maxlength="6" v-model="item.val" required>
                                    </td>
                                    <td>${{price(item.tot = item.can * item.val)}}</td>
                                    <td>{{item.act}}</td>
                                    <td>
                                        <select class="tab-input" v-model="item.est" required>
                                            <option value="1">Pendiente</option>
                                            <option value="2">Pagado</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="tab-input" v-model="item.for" required>
                                            <option value="">-- Seleccione --</option>
                                            <option v-for="item in list_formas_pago" v-bind:value="item.id">{{item.nom}}</option>
                                        </select>
                                    </td>
                                    <td><button type="button" class="btn btn-danger btn-sm" @click="remover_old(index)"><span
                                                class="fa fa-trash"></span></button></td>
                                </tr>

                                <tr v-if="f2_detalles_new.length > 0">
                                <td class="gris">Detalles nuevos</td></tr>
                                <tr v-for="(item, index) in f2_detalles_new">
                                <td>
                                        <select v-model="item.tip" required>
                                            <option value="">-- Seleccione --</option>
                                            <option v-for="item in list_conceptos" v-bind:value="item.id">{{item.nom}} - {{item.cod}}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="tab-input" placeholder="Detalle..." v-model="item.des"
                                            required>
                                    </td>
                                    <td>
                                        <select class="tab-input" v-model="item.can" required>
                                            <option v-for="item in list_cantidades" v-bind:value="item.id">{{item.nom}}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" style="width: 100px;" class="tab-input" min="0" max="999999"
                                            maxlength="6" v-model="item.val" placeholder="000000" required>
                                    </td>
                                    <td>${{price(item.tot = item.can * item.val)}}</td>
                                    <td>{{item.act}}</td>
                                    <td>
                                        <select class="tab-input" v-model="item.est" required>
                                            <option value="1">Pendiente</option>
                                            <option value="2">Pagado</option>
                                        </select>
                                    </td>
                                     <td>
                                        <select class="tab-input" v-model="item.for" required>
                                            <option value="">-- Seleccione --</option>
                                            <option v-for="item in list_formas_pago" v-bind:value="item.id">{{item.nom}}</option>
                                        </select>
                                    </td>
                                    <td><button type="button" class="btn btn-danger btn-sm" @click="remover_new(index)"><span class="fa fa-trash"></span></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <small class="gris mt-4">Recuerde guardar todos los cambios antes de salir.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
            <div class="d-flex justify-content-center" style="height: 400px; padding-top: 170px;" v-if="loading">
            <div class="spinner-grow align-middle" role="status">
            <span class="sr-only">Loading...</span>
            </div></div>
            
        </div>
    </div>
</div>