// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        //
        tbinfo: 'partido',
        // Form
        f1_id: '',
        f1_fec: '',
        f1_lug: '',
        f1_hor: '',
        f1_dur: 0,
        f1_cat: '',
        f1_vs: '',
        f1_loc: 0,
        f1_vis: 0,
        f1_car: '',
        f1_sis: '',
        f1_jue: '',
        f1_obs: '',
        f1_sed: '',
        titulares: [
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 1, eva: '', min: '', li: '' },
        ],
        suplentes: [
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
            { id: '', g: '', ta: '', tr: '', jug: 0, eva: '', min: '', li: '' },
        ],
        // List
        list_partidos: [],
        list_categorias: [],
        list_caracteres: [],
        list_sistemas: [],
        // 
        list_jugadores: [],
        load: false,
        sistema: '',
        sedes_global: [],
        global_sede: (rol!=2&&rol!=4)?'':-1,
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.list_partidos.length).toString();
        },
        list_disponibles() {
            var self = this;
            return this.list_jugadores.filter(function (item) {
                return self.buscarTitular(item.id);
            });
        },
        sistemaImg(){
            if (this.f1_sis!=''){
                return this.list_sistemas[this.f1_sis - 1].nom;
            }else{
                return null;
            }
        }
    },
    methods: {
        resetForm() {
            this.f1_id = '';
            this.f1_fec = '';
            this.f1_lug = '';
            this.f1_hor = '';
            this.f1_dur = 0;
            this.f1_cat = '';
            this.f1_vs = '';
            this.f1_loc = 0;
            this.f1_vis = 0;
            this.f1_car = '';
            this.f1_sis = '';
            this.f1_jue = '';
            this.f1_obs = '';
            this.titulares = [
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 1, min: '', eva: '', li: '' },
            ];
            this.suplentes = [
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
                { id: '', g: '', ta: '', tr: '', jug: 0, min: '', eva: '', li: '' },
            ];
            this.cargarJugadores();
        },
        cargarPartidos() {
            var self = this;
            var data = {
                function: 'cargarPartidos',
                sed: this.global_sede
            };
            function succes(s) {
                var data = JSON.parse(s);
                self.list_partidos = [];
                data.forEach(f => {
                    self.list_partidos.push({
                        id: f[0],
                        fec: f[1],
                        cat: f[2],
                        car: f[3],
                        vs: f[4],
                        loc: f[5],
                        vis: f[6]
                    });
                });
            }
            _callAjax(data, succes);
        },
        cargarCategorias() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_categorias = [];
                data.forEach(function (f) {
                    self.list_categorias.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('categorias', success);
        },
        cargarSistemas() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_sistemas = [];
                data.forEach(function (f) {
                    self.list_sistemas.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('tiposistema', success);
        },
        cargarCaracteres() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_caracteres = [];
                data.forEach(function (f) {
                    self.list_caracteres.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('tipoencuentro', success);
        },
        cargarJugadores() {
            var self = this;
            var data = {
                function: 'cargarJugadoresAsistencia',
                cat: this.f1_cat,
                sed: this.f1_sed
            };
            function success(s) {
                var data = JSON.parse(s);
                self.list_jugadores = [];
                data.forEach(f => {
                    self.list_jugadores.push({
                        id: f[0],
                        nom: f[1],
                        ape: f[2],
                        num: f[3],
                        idx: 0
                    });
                });
            }
            _callAjax(data, success);
        },
        buscarTitular(id) {
            this.titulares.forEach(f => {
                console.log(f + '@' + id);
                if (f === id) {
                    return true;
                } else {
                    return false;
                }
            });
        },
        numero(i) {
            var num = '';
            this.list_jugadores.forEach(f => {
                if (f.id == this.titulares[i].id) {
                    num = f.num;
                }
            });
            return num;
        },
        numero2(i) {
            var num = '';
            this.list_jugadores.forEach(f => {
                if (f.id == this.suplentes[i].id) {
                    num = f.num;
                }
            });
            return num;
        },
        guardarPartido(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'guardarPartido',
                fec: this.f1_fec,
                hor: this.f1_hor,
                lug: this.f1_lug,
                dur: this.f1_dur,
                equ: this.f1_loc,
                con: this.f1_vis,
                cat: this.f1_cat,
                vs: this.f1_vs,
                car: this.f1_car,
                sis: this.f1_sis,
                jue: this.f1_jue,
                obs: this.f1_obs,
                tit: this.titulares,
                sup: this.suplentes,
                sed: this.f1_sed
            };
            function success(s) {
                if (s == 'ok') {
                    alert('Partido guardado correctamente');
                    _cerrarModal('#nuevoPartidoModal');
                    self.cargarPartidos();
                } else {
                    alert('Se ha producido un error');
                }
            }
            _callAjax(data, success);
        },
        buscarPartido(id) {

            this.resetForm();
            this.load = false;
            var self = this;
            var data = {
                function: 'buscarPartido',
                id: id
            };
            function success(s) {
                var data = JSON.parse(s)[0];
                self.f1_id = data[0];
                self.f1_fec = data[1];
                self.f1_lug = data[2];
                self.f1_hor = data[3];
                self.f1_dur = data[4];
                self.f1_cat = data[5];
                self.f1_vs = data[6];
                self.f1_loc = data[7];
                self.f1_vis = data[8];
                self.f1_car = data[9];
                self.f1_sis = data[10];
                self.f1_jue = data[11];
                self.f1_obs = data[12];
                self.f1_sed = data[13];
                self.cargarJugadores();
                // load 
                data[14].forEach((f, i) => {
                    self.titulares[i] = {
                        id: f[1],
                        g: f[3],
                        ta: f[4],
                        tr: f[5],
                        jug: f[6],
                        eva: f[8],
                        min: f[7],
                        li: ''
                    };
                });
                data[15].forEach((f, i) => {
                    self.suplentes[i] = {
                        id: f[1],
                        g: f[3],
                        ta: f[4],
                        tr: f[5],
                        jug: f[6],
                        eva: f[8],
                        min: f[7],
                        li: ''
                    };
                });
                self.load = true;
            }
            _callAjax(data, success);
        },
        actualizarPartido(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'actualizarPartido',
                id: this.f1_id,
                fec: this.f1_fec,
                hor: this.f1_hor,
                lug: this.f1_lug,
                dur: this.f1_dur,
                equ: this.f1_loc,
                con: this.f1_vis,
                cat: this.f1_cat,
                vs: this.f1_vs,
                car: this.f1_car,
                sis: this.f1_sis,
                jue: this.f1_jue,
                obs: this.f1_obs,
                tit: this.titulares,
                sup: this.suplentes,
                sed: this.f1_sed
            };
            function success(s) {
                if (s == 'ok') {
                    alert('Partido actualizado correctamente');
                    _cerrarModal('#editarPartidoModal');
                    self.cargarPartidos();
                } else {
                    alert('Se ha producido un error');
                }
            }
            _callAjax(data, success);
        },
        eliminarPartido(id) {
            var c = confirm('¿Desea eliminar este partido?');
            if (c) {
                var self = this;
                var data = {
                    function: 'eliminarPartido',
                    id: id
                };
                function success(s) {
                    if (s == 'ok') {
                        alert('Partido eliminado correctamente');
                        self.cargarPartidos();
                    } else {
                        alert('Se ha producido un error');
                    }
                }
                _callAjax(data, success);
            }
        },
        eliminarPartidoJugador(id, i, tit) {
            var self = this;
            var data = {
                function: 'eliminarJugadorPartido',
                jug: id,
                par: this.f1_id
            };
            console.log(id);
            if (id != '') {
                var c = confirm('¿Desea eliminar este jugador de la lista?');
                if (c) {
                    function success(s) {
                        if (s == 'ok') {
                            alert('Jugador eliminado de la lista correctamente');
                            if (tit == 1) {
                                self.titulares[i].id = '';
                                self.titulares[i].g = '';
                                self.titulares[i].ta = '';
                                self.titulares[i].tr = '';
                                self.titulares[i].jug = 1;
                                self.titulares[i].eva = '';
                                self.titulares[i].min = '';
                                self.titulares[i].li = '';
                            } else {
                                self.suplentes[i].id = '';
                                self.suplentes[i].g = '';
                                self.suplentes[i].ta = '';
                                self.suplentes[i].tr = '';
                                self.suplentes[i].jug = 0;
                                self.suplentes[i].eva = '';
                                self.suplentes[i].min = '';
                                self.suplentes[i].li = '';
                            }
                            app.$forceUpdate();
                        } else {
                            alert('Se ha producido un error');
                        }
                    }
                    _callAjax(data, success);
                }
            }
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
    },
    mounted() {
        this.cargarSedesGlobal();
        this.cargarPartidos();
        this.cargarCategorias();
        this.cargarSistemas();
        this.cargarCaracteres();
    }
});