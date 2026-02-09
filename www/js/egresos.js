// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        y: (new Date()).getFullYear(),
        m: (new Date()).getMonth(),
        list_años: [],
        list_meses: [
            { id: 1, nom: "Enero" },
            { id: 2, nom: "Febrero" },
            { id: 3, nom: "Marzo" },
            { id: 4, nom: "Abril" },
            { id: 5, nom: "Mayo" },
            { id: 6, nom: "Junio" },
            { id: 7, nom: "Julio" },
            { id: 8, nom: "Agosto" },
            { id: 9, nom: "Septiembre" },
            { id: 10, nom: "Octubre" },
            { id: 11, nom: "Noviembre" },
            { id: 12, nom: "Diciembre" }
        ],
        // Toolbar
        search: '',
        tbinfo: 'egreso',
        // Tables
        tab_egresos: [],
        // Lista
        list_tipo: [],
        cuentas: [],
        sedes_global: [],
        // UI
        f1_id: '',
        f1_fec: '',
        f1_tip: '',
        f1_rec: '',
        f1_des: '',
        f1_gas: '',
        f1_sed: '',
        f1_cue: '',
        mes: "",
        año: "",
        sed: "",
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.egresos.length).toString();
        },
        // Tabla
        egresos() {
            var self = this;
            if (this.search != "") {
                return this.tab_egresos.filter(function (item) {
                    return item.are == self.search;
                });
            } else {
                return this.tab_egresos;
            }
        }
    },
    methods: {
        start() {
            for (let i = this.y; i >= 2019; i--) {
                this.list_años.push({
                    id: i,
                    nom: i
                });
            }

            this.año = this.y;
            this.mes = this.m + 1;
        },
        // Toolbar

        // UI
        fileChange(e) {
            const file = e.target.files[0];
            this.f1_url = URL.createObjectURL(file);
        },
        resetForm() {
            this.f1_id = '';
            this.f1_fec = '';
            this.f1_tip = '';
            this.f1_rec = '';
            this.f1_des = '';
            this.f1_gas = '';
            this.f1_sed = '';
            this.f1_cue = '';
            document.getElementById("form1").reset();
        },
        // Tabla
        cargarEgresos() {
            var self = this;
            var data = {
                function: 'cargarEgresos', mes: this.mes, anio: this.año, sed: this.sed
            };
            function success(s) {
                var tmp = JSON.parse(s);
                self.tab_egresos = [];
                tmp.forEach(f => {
                    self.tab_egresos.push({
                        id: f[0],
                        fec: f[1],
                        tip: f[9],
                        rec: f[3],
                        des: f[4],
                        gas: f[5],
                        sed: f[6],
                        cue: f[12]
                    });
                });
            }
            _callAjax(data, success);
        },
        // Opciones
        guardarEgreso(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'guardarEgreso',
                fec: this.f1_fec,
                tip: this.f1_tip,
                rec: this.f1_rec,
                des: this.f1_des,
                gas: this.f1_gas,
                sed: this.f1_sed,
                cue: this.f1_cue,
            };
            function success(s) {
                if (s == "ok") {
                    alert("Egreso guardado exitosamente");
                    _cerrarModal("#nuevoEgresoModal");
                    self.cargarEgresos();
                } else {
                    alert("Hubo error al guardar");
                }
            }

            _callAjax(data, success);
        },
        actualizarEgreso(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'actualizarEgreso',
                id: this.f1_id,
                fec: this.f1_fec,
                tip: this.f1_tip,
                rec: this.f1_rec,
                des: this.f1_des,
                gas: this.f1_gas,
                sed: this.f1_sed,
                cue: this.f1_cue
            };

            function success(s) {
                console.log(s);
                if (s == "ok") {
                    alert("Egreso actualizado exitosamente");
                    _cerrarModal("#editarEgresoModal");
                    self.cargarEgresos();
                } else {
                    alert("Hubo un error al actualizar");
                }
            }

            _callAjax(data, success);
        },
        buscarEgreso(id) {
            var self = this;
            var data = { function: 'buscarEgreso', id: id };
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.f1_id = f[0];
                    self.f1_fec = f[1];
                    self.f1_tip = f[2];
                    self.f1_rec = f[3];
                    self.f1_des = f[4];
                    self.f1_gas = f[5];
                    self.f1_sed = f[6];
                    self.f1_cue = f[7];
                });
            }
            _callAjax(data, success);
        },
        eliminarEgreso(id) {
            var self = this;
            var resp = confirm('¿Desea eliminar este egreso?');
            if (resp) {
                var data = {
                    function: 'eliminarEgreso',
                    id: id,
                };
                function success(s) {
                    if (s == 'ok') {
                        alert('Egreso eliminado correctamente');
                        self.cargarEgresos();
                    } else {
                        alert("Se ha producido un error al eliminar");
                    }
                }
                _callAjax(data, success);
            }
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
                    });
                });
            }
            _cargarLista('sedes_global', success);
        },
        cargarTipos() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_tipo = [];
                data.forEach(f => {
                    self.list_tipo.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista('tipos_egreso', success);
        },
        cargarCuentas() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.cuentas = [];
                data.forEach(f => {
                    self.cuentas.push({
                        id: f[0],
                        nom: f[1],
                        cod: f[2],
                        tip: f[3]
                    });
                });
            }
            _cargarLista('cuentas', success);
        },
    },
    mounted() {
        this.start();
        this.cargarTipos();
        this.cargarCuentas();
        this.cargarEgresos();
        this.cargarSedes();
    }
});
