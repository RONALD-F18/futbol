// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        // Toolbar
        filter: false,
        tbinfo: 'funcionario',
        search: '',
        listas: [],
        // Tables
        tab_funcionarios: [],
        // Lista
        list_eps: [],
        list_cargos: [],
        list_roles: [],
        sedes_global: [],
        // UI
        access: false,
        // Formulario
        f1_url: _host + 'www/img/default.png',
        f1_url_old: '',
        f1_doc: '',
        f1_nom: '',
        f1_ape: '',
        f1_tel: '',
        f1_cel: '',
        f1_cor: '',
        f1_eps: '',
        f1_car: '',
        f1_dir: '',
        f1_per: '',
        f1_log: '',
        f1_rol: '',
        f1_acc: '',
        //
        f1_usu: ''
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.funcionarios.length).toString();
        },
        // Tabla
        funcionarios() {
            var self = this;
            if (this.search != "") {
                return this.tab_funcionarios.filter(function (item) {
                    return item.are == self.search;
                });
            } else {
                return this.tab_funcionarios;
            }
        }
    },
    methods: {
        // Toolbar
        changeFilter() {
            this.filter = !this.filter;
            if (!this.filter) {
                this.search = '';
            }
        },
        cargarAreas() {
            var self = this;
            function success(s) {
                self.listas = JSON.parse(s);
            }
            _cargarLista('areas', success);
        },
        // UI
        fileChange(e) {
            const file = e.target.files[0];
            this.f1_url = URL.createObjectURL(file);
        },
        resetPhoto(url) {
            document.getElementById("upload").value = "";
            if (url == "") {
                this.f1_url = _host + "www/img/default.png";
            } else {
                this.f1_url = _host + url;
            }
        },
        resetForm() {
            this.f1_url = _host + 'www/img/default.png';
            this.f1_url_old = '';
            this.f1_id = '';
            this.f1_doc = '';
            this.f1_nom = '';
            this.f1_ape = '';
            this.f1_tel = '';
            this.f1_cel = '';
            this.f1_dir = '';
            this.f1_cor = '';
            this.f1_per = '';
            this.f1_car = '';
            this.f1_eps = '';
            this.f1_log = '';
            this.f1_acc = '';
            this.f1_rol = '';
            this.f1_usu = '';
            document.getElementById("form1").reset();
        },
        // Tabla
        cargarFuncionarios() {
            var self = this;
            var data = {
                function: 'cargarFuncionarios'
            };
            function success(s) {
                var tmp = JSON.parse(s);
                self.tab_funcionarios = [];
                tmp.forEach(f => {
                    self.tab_funcionarios.push({
                        id: f[0],
                        doc: f[1],
                        nom: f[2],
                        ape: f[3],
                        cel: f[4],
                        ema: f[5],
                        car: f[6],
                        are: f[7],
                        usu: f[8],
                        fot: f[9]
                    });
                });
            }
            _callAjax(data, success);
        },
        // Opciones
        guardarFuncionario(e) {
            e.preventDefault();
            var self = this;
            var fileSelect = document.getElementById('upload');
            var file = fileSelect.files;

            var sedes = JSON.parse(JSON.stringify(this.getSedes()));

            var data = {
                function: 'guardarFuncionario',
                doc: this.f1_doc,
                nom: this.f1_nom,
                ape: this.f1_ape,
                url: null,
                tel: this.f1_tel,
                cel: this.f1_cel,
                cor: this.f1_cor,
                dir: this.f1_dir,
                per: this.f1_per,
                car: this.f1_car,
                eps: this.f1_eps,
                log: this.f1_log,
                acc: this.f1_acc,
                rol: this.f1_rol,
                sed: JSON.stringify(sedes)
            };
            function success(s) {
                if (s == "ok") {
                    alert("Funcionario guardado exitosamente");
                    _cerrarModal("#nuevoFuncionarioModal");
                    self.cargarFuncionarios();
                } else {
                    alert("Hubo error al guardar");
                }
            }
            //Check type
            if (file.length > 0) {
                if (file[0].type.match('image.*')) {
                    data.url = file[0];
                    var cs = _callAjaxFile("guardarFuncionario", data);
                    cs.onreadystatechange = function () {
                        if (this.readyState == 4 && this.status == 200) {
                            success(this.responseText);
                        }
                    }
                } else {
                    alert("El archivo no es una imagen");
                }
            } else {
                _callAjax(data, success);
            }
        },
        actualizarFuncionario(e) {
            e.preventDefault();
            var self = this;
            var fileSelect = document.getElementById('upload');
            var file = fileSelect.files;
            var sedes = JSON.parse(JSON.stringify(this.getSedes()));
            var data = {
                function: 'actualizarFuncionario',
                id: this.f1_id,
                doc: this.f1_doc,
                nom: this.f1_nom,
                ape: this.f1_ape,
                url: null,
                url_old: this.f1_url_old,
                tel: this.f1_tel,
                cel: this.f1_cel,
                cor: this.f1_cor,
                dir: this.f1_dir,
                per: this.f1_per,
                car: this.f1_car,
                eps: this.f1_eps,
                log: this.f1_log,
                acc: this.f1_acc,
                rol: this.f1_rol,
                usu: this.f1_usu,
                sed: JSON.stringify(sedes)
            };

            function success(s) {
                console.log(s);
                if (s == "ok") {
                    alert("Funcionario actualizado exitosamente");
                    _cerrarModal("#editarFuncionarioModal");
                    self.cargarFuncionarios();
                } else {
                    alert("Hubo un error al actualizar");
                }
            }

            //Check type
            if (file.length > 0) {
                if (file[0].type.match('image.*')) {
                    data.url = file[0];
                    var cs = _callAjaxFile("actualizarFuncionario", data);
                    cs.onreadystatechange = function () {
                        if (this.readyState == 4 && this.status == 200) {
                            success(this.responseText);
                        }
                    }
                } else {
                    alert("El archivo no es una imagen");
                }
            } else {
                _callAjax(data, success);
            }
        },
        buscarFuncionario(id) {
            var self = this;
            var data = { function: 'buscarFuncionario', id: id };
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.f1_url = _host + f[4];
                    self.f1_url_old = f[4];
                    self.f1_id = f[0];
                    self.f1_doc = f[1];
                    self.f1_nom = f[2];
                    self.f1_ape = f[3];
                    self.f1_tel = f[5];
                    self.f1_cel = f[6];
                    self.f1_dir = f[7];
                    self.f1_cor = f[8];
                    self.f1_per = f[10]
                    self.f1_car = f[9];
                    self.f1_eps = f[11];
                    self.f1_log = f[12];
                    self.f1_acc = f[13];
                    self.f1_rol = (f[14] == "0") ? "" : f[14];
                    self.f1_usu = f[15];
                    self.sedes_global.forEach(item => {
                        item.checked = false;
                    })
                    try {
                        self.f1_roles = JSON.parse(f[16]);
                        self.f1_roles.forEach((e) => {
                            console.log(e)
                            self.sedes_global.forEach(item => {
                                if (item.id == e) {
                                    item.checked = true;
                                }
                            })
                        })
                    } catch (error) {
                        // None   
                    }

                });
            }
            _callAjax(data, success);
        },
        eliminarFuncionario(id, usu, fot) {
            var self = this;
            var resp = confirm('Si existen registros que dependan de este pasaran a estado “indefinido” y deberán ser actualizados manualmente.\n¿Desea eliminar este funcionario?');
            if (resp) {
                var data = {
                    function: 'eliminarFuncionario',
                    id: id,
                    usu: usu,
                    fot: fot
                };
                function success(s) {
                    if (s == 'ok') {
                        alert('Funcionario eliminado correctamente');
                        self.cargarFuncionarios();
                    } else {
                        alert("Se ha producido un error al eliminar");
                    }
                }
                _callAjax(data, success);
            }
        },
        getSedes() {
            var tmp = [];
            this.sedes_global.forEach(item=>{
                if(item.checked){
                    tmp.push(item.id);
                }
            });
            console.log(tmp);
            return tmp;
        },
        // Datos
        cargarCargos() {
            var self = this;
            var data = { function: 'cargarCargos' };
            function success(s) {
                var data = JSON.parse(s);
                self.list_cargos = [];
                data.forEach(f => {
                    self.list_cargos.push({
                        id: f[0],
                        nom: f[1],
                    })
                });
            }
            _callAjax(data, success);
        },
        cargarEps() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_eps = [];
                data.forEach(f => {
                    self.list_eps.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista('eps', success);
        },
        cargarRoles() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_roles = [];
                data.forEach(f => {
                    self.list_roles.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista('roles', success);
        },
        cargarSedes() {
            var self = this;

            function success(s) {
                var data = JSON.parse(s);
                self.sedes_global = [];
                data.forEach(function (f) {
                    self.sedes_global.push({
                        id: f[0],
                        nom: f[1],
                        checked: false
                    });
                });
            }
            _cargarLista('sedes_global', success);
        }
    },
    mounted() {
        this.cargarAreas();
        this.cargarFuncionarios();
        this.cargarEps();
        this.cargarCargos();
        this.cargarRoles();
        this.cargarSedes();
    }
});
