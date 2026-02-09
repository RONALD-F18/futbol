// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        //
        tbinfo: 'jugador',
        //
        y: (new Date()).getFullYear(),
        m: (new Date()).getMonth(),
        d: (new Date()).getDate(),
        //
        dia: '',
        mes: '',
        anio: '',
        categoria: '',
        sede: '',
        global_sede: (rol!=2&&rol!=4)?'':-1,
        //
        list_dias: 0,
        list_anios: [],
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
        list_categorias: [],
        list_sedes: [],
        list_jugadores: [],
        list_asistencias: [],
        list_tipoasistencia: [],
        sedes_global: [],
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.list_jugadores.length, 'es').toString();
        }
    },
    methods: {
        start() {
            for (let i = this.y; i >= 2019; i--) {
                this.list_anios.push({
                    id: i,
                    nom: i
                });
            }
            this.anio = this.y;
            this.mes = this.m + 1;
            this.list_dias = this.diasEnUnMes(this.mes, this.anio);
            this.dia = this.d;
        },
        actualizarTabla() {
            this.list_dias = this.diasEnUnMes(this.mes, this.anio);
            this.cargarJugadores();
            this.cargarAsistencia();
            this.cargarAsistencias();
        },
        diasEnUnMes(mes, año) {
            return new Date(año, mes, 0).getDate();
        },
        cargarCategorias() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_categorias = [];
                data.forEach((f, i) => {
                    self.list_categorias.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista('categorias', success);
        },
        cargarSedes() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_sedes = [];
                data.forEach(f => {
                    self.list_sedes.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista('sedes', success);
        },
        cargarSedesGlobal() {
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
        cargarTipoAsistencia() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_tipoasistencia = [];
                data.forEach(f => {
                    self.list_tipoasistencia.push({
                        id: f[0],
                        nom: f[1],
                        tag: f[2]
                    });
                });
            }
            _cargarLista('tipoasistencia', success);
        },
        cargarJugadores() {
            var self = this;
            var data = {
                function: 'cargarJugadoresAsistencia',
                cat: this.categoria,
                sed: this.global_sede
            };
            function success(s) {
                var data = JSON.parse(s);
                self.list_asistencias = [];
                self.list_jugadores = [];
                data.forEach(f => {
                    self.list_jugadores.push({
                        id: f[0],
                        nom: f[1],
                        ape: f[2],
                        num: f[3]
                    });
                    self.list_asistencias.push({
                        id: f[0],
                        val: ''
                    });
                });
            }
            _callAjax(data, success);
        },
        guardarAsistencia(e) {
            e.preventDefault();
            var self = this;
            var asistencias = [];
            this.list_asistencias.forEach(f => {
                asistencias.push([f.id, f.val]);
            });
            var data = {
                function: 'guardarAsistencia',
                cat: self.categoria,
                dia: self.dia,
                mes: self.mes,
                anio: self.anio,
                asi: asistencias,
                sed: self.sede
            };
            function success(s) {
                if (s == 'ok') {
                    alert('Asistencia guardada correctamente');
                } else {
                    alert('Se ha producido un error');
                }
            }

            _callAjax(data, success);
        },
        cargarAsistencia() {
            var self = this;
            var data = {
                function: 'cargarAsistencia',
                cat: self.categoria,
                dia: self.dia,
                mes: self.mes,
                anio: self.anio
            };

            function success(s) {
                var data = JSON.parse(s);
                self.sede = '';
                if (data.length > 0) {
                    self.sede = data[0][5];
                }
                localStorage.setItem('cat', self.categoria);
            }

            _callAjax(data, success);
        },
        cargarAsistencias() {
            var self = this;
            var data = {
                function: 'cargarAsistencias',
                cat: self.categoria,
                dia: self.dia,
                mes: self.mes,
                anio: self.anio
            };

            function success(s) {
                var data = JSON.parse(s);
                self.list_asistencias.forEach(f => {
                    data.forEach(ff => {
                        if (f.id == ff[1]) {
                            f.val = ff[2];
                        }
                    });
                });
            }

            _callAjax(data, success);
        }
    },
    mounted() {
        this.start();
        this.cargarCategorias();
        this.cargarSedes();
        this.cargarTipoAsistencia();
        this.categoria = (localStorage.getItem('cat') != null) ? localStorage.getItem('cat') : '';
        if (this.categoria != '') {
            this.actualizarTabla();
        }
        this.cargarSedesGlobal();
    }
});