// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        lista: 1,
        tablas: [],
        registros: [],
        list: [],
        tbinfo: 'registro',
        id: '',
        i1: '',
        i2: '',
        i3: ''
    },
    computed: {
        group() {
            var self = this;
            if (this.tablas.length > 0) {
                return this.tablas.filter(function (item) {
                    return item.id == self.lista;
                })[0].gru;
            }
        },
        tag() {
            var self = this;
            if (this.tablas.length > 0) {
                return this.tablas.filter(function (item) {
                    return item.id == self.lista;
                })[0].tag;
            }
        },
        code(){
            var self = this;
            if (this.tablas.length > 0) {
                return this.tablas.filter(function (item) {
                    return item.id == self.lista;
                })[0].code;
            }
        },
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.registros.length);
        }
    },
    methods: {
        cargarTablas() {
            var self = this;
            var data = { function: 'cargarTablas' };
            function success(s) {
                var data = JSON.parse(s);
                self.tablas = [];
                data.forEach(function (f) {
                    self.tablas.push({
                        id: f[0],
                        nom: f[1],
                        gru: f[2],
                        tag: f[3],
                        code: f[4]
                    });
                });
            }
            _callAjax(data, success);
        },
        listarRegistros() {
            this.registros = [];
            var self = this;
            var data = { function: 'listarRegistros', tab: this.lista };
            function success(s) {
                var data = JSON.parse(s);
                self.registros = [];
                data.forEach(function (f) {
                    self.registros.push({
                        id: f[0],
                        nom: f[1],
                        gru: (f[2]) ? f[2] : '',
                        code: (f[3]) ? f[3] : (f[2]) ? f[2] : '',
                    });
                });
                self.cargarGrupo();
            }
            _callAjax(data, success);

        },
        guardarRegistros(e) {
            e.preventDefault();
            var self = this;
            var data = { function: 'guardarRegistros', tab: this.lista, items: [this.i1, this.i2, this.i3] };
            function success(s) {
                if (s == "ok") {
                    alert("Registro guardado correctamente");
                    _cerrarModal("#nuevoRegistroModal");
                    self.registros = [];
                    self.listarRegistros();
                } else {
                    alert("Se ha producido un error");
                }
            }
            _callAjax(data, success);
        },
        cargarGrupo() {
            var self = this;
            if (this.group != '') {
                var data = { function: 'cargarGrupo', tab: this.lista };
                function success(s) {
                    var data = JSON.parse(s);
                    self.list = [];
                    data.forEach(f => {
                        self.list.push({
                            id: f[0],
                            nom: f[1]
                        });
                    });
                }
                _callAjax(data, success);
            }
        },
        actualizarRegistro(e) {
            e.preventDefault();
            var self = this;
            var data = { function: 'actualizarRegistro', tab: this.lista, items: [this.i1, this.i2, this.i3], id: this.id };
            function success(s) {
                if (s == "ok") {
                    alert("Registro actualizado correctamente");
                    _cerrarModal("#editarRegistroModal");
                    self.registros = [];
                    self.listarRegistros();
                } else {
                    alert("Se ha producido un error");
                }
            }
            _callAjax(data, success);
        },
        resetForm() {
            this.i1 = '';
            this.i2 = '';
            this.i3 = '';
            document.getElementById("form1").reset();
        },
        ver(i) {
            var self = this;
            this.resetForm();
            this.id = this.registros[i].id;
            this.i1 = this.registros[i].nom;
            if (this.group != '') {
                this.i3 = this.list.filter(function (f) {
                    return f.nom == self.registros[i].gru;
                })[0].id;
            } else if (this.tag != '') {
                this.i2 = this.registros[i].gru;
            } 
            if(this.code != ''){
                this.i2 = this.registros[i].code;
            }
        },
        eliminar(id) {
            var conf = confirm('Todos los campos que dependan de este registro pasarán a estado "Indefinido" y deberán ser actualizados manualmente. \n¿Esta seguro que desea eliminarlo? ')
            if (conf) {
                var self = this;
                var data = { function: 'eliminarRegistro', tab: this.lista, id: id };
                function success(s) {
                    if (s == "ok") {
                        alert("Registro eliminado correctamente");
                        self.registros = [];
                        self.listarRegistros();
                    } else {
                        alert("Se ha producido un error");
                    }
                }
                _callAjax(data, success);
            }
        },
        mostrarInformacion(){
            alert("Use estas opciones con precaución...\nNo podrá revertir los cambios una vez actualice o elimine un registro.\nSi tiene dudas al momento de hacer una modificación al sistema no dude en comunicarse con el servicio de soporte técnico.");
        }
    },
    mounted() {
        this.cargarTablas();
        this.listarRegistros();
    }
});