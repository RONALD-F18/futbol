// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        //Switch
        search: false,
        filter: false,
        tbinfo: 'jugador',
        //Tablas
        tab_jugadores: [],
        //Listas
        categorias: [],
        posiciones: [],
        eps: [],
        jornadas: [],
        entrenadores: [],
        parentesco: [],
        clasificacion: [],
        tipdoc: [],
        rh: [],
        genero: [],
        perfiles: [],
        estados: [],
        sedes_global: [],
        //Formularios
        /*busqueda*/
        q: "",
        q1: 1,
        q2: "all",
        q3: 'all',
        f1_id: "",
        f1_a_id: "",
        f1_url: _host + "www/img/default.png",
        f1_url_old: "",
        /*Jugador*/
        f1_tdo: "",
        f1_doc: "",
        f1_nom: "",
        f1_ape: "",
        f1_gen: "",
        f1_nac: "",
        f1_cor: "",
        f1_dir: "",
        f1_tel: "",
        f1_cat: "",
        f1_pos: "",
        f1_num: "",
        f1_per: "",
        f1_rh: "",
        f1_col: "",
        f1_gra: "",
        f1_jorEsc: "",
        f1_pes: "",
        f1_alt: "",
        f1_tal: "",
        f1_clu: "",
        f1_eps: "",
        f1_est: "",
        f1_jor: "",
        f1_ent: "",
        f1_cla: "",
        f1_gru: "",
        f1_ing: "",
        f1_sed: '',
        /*Acudiente 1*/
        f1_a1_nom: "",
        f1_a1_ape: "",
        f1_a1_tel: "",
        f1_a1_cor: "",
        f1_a1_par: "",
        f1_a1_emp: "",
        f1_a1_pro: "",
        f1_a1_nac: "",
        /*Acudiente 2*/
        f1_a2_nom: "",
        f1_a2_ape: "",
        f1_a2_tel: "",
        f1_a2_cor: "",
        f1_a2_par: "",
        f1_a2_emp: "",
        f1_a2_pro: "",
        f1_a2_nac: ""
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.jugadores.length, 'es');
        },
        jugadores() {
            var self = this;
            var tmp = this.tab_jugadores;
            if (this.q != "") {
                tmp = tmp.filter(function (item) {
                    return (item.nom.toLowerCase().indexOf(self.q.toLowerCase()) > -1 || item.ape.toLowerCase().indexOf(self.q.toLowerCase()) > -1 || item.doc.toLowerCase().indexOf(self.q.toLowerCase()) > -1);
                });
            }


            tmp = tmp.filter(function (item) {
                return item.mat === self.q1.toString();
            });

            if (self.q2.toString() != '' && self.q2.toString() != 'all') {
                tmp = tmp.filter(function (item) {
                    return item.cat === self.q2.toString();
                });
            }

            if (self.q3.toString() != '' && self.q3.toString() != 'all') {
                tmp = tmp.filter(function (item) {
                    return item.sed === self.q3.toString();
                });
            }
            return tmp;
        }
    },
    methods: {
        onFileChange(e) {
            const file = e.target.files[0];
            this.f1_url = URL.createObjectURL(file);
        },
        restablecer(url) {
            document.getElementById("upload").value = "";
            if (url == "") {
                this.f1_url = _host + "www/img/default.png";
            } else {
                this.f1_url = _host + url;
            }
        },
        resetForm(f) {
            switch (f) {
                case 1:
                    this.f1_url = _host + "www/img/default.png";
                    this.f1_id = "";
                    this.f1_tdo = "";
                    this.f1_doc = "";
                    this.f1_nom = "";
                    this.f1_ape = "";
                    this.f1_gen = "";
                    this.f1_nac = "";
                    this.f1_cor = "";
                    this.f1_dir = "";
                    this.f1_tel = "";
                    this.f1_cat = "";
                    this.f1_pos = "";
                    this.f1_num = "";
                    this.f1_per = "";
                    this.f1_rh = "";
                    this.f1_pes = "";
                    this.f1_alt = "";
                    this.f1_tal = "";
                    this.f1_col = "";
                    this.f1_gra = "";
                    this.f1_jorEsc = "";
                    this.f1_clu = "";
                    this.f1_eps = "";
                    this.f1_est = "";
                    this.f1_jor = "";
                    this.f1_ent = "";
                    this.f1_cla = "";
                    this.f1_gru = "";
                    this.f1_ing = "";
                    this.f1_a1_nom = "";
                    this.f1_a1_ape = "";
                    this.f1_a1_tel = "";
                    this.f1_a1_cor = "";
                    this.f1_a1_par = "";
                    this.f1_a1_nac = "";
                    this.f1_a1_emp = "";
                    this.f1_a1_pro = "";
                    this.f1_a2_nom = "";
                    this.f1_a2_ape = "";
                    this.f1_a2_tel = "";
                    this.f1_a2_cor = "";
                    this.f1_a2_par = "";
                    this.f1_a2_nac = "";
                    this.f1_a2_emp = "";
                    this.f1_a2_pro = "";
                    document.getElementById("form1").reset();
                    break;
                default:
                    break;
            }
        },
        find() {
            if (this.search == true) {
                this.q = "";
                this.cargarJugadores();
            }
            this.search = !this.search;
            if (this.search == true) {
                setTimeout(() => {
                    this.$refs.search.focus();
                }, 250);
            }
        },
        submitSearch() {
            this.$refs.search.blur();
        },
        crearEps() {
            var self = this;
            var eps = prompt("Nombre de la nueva EPS");
            if (eps != null) {
                //save eps
                var data = { function: 'guardarEPS', nom: eps };
                function success(s) {
                    if (s != "error") {
                        self.cargarEps();
                        //select eps id
                        self.f1_eps = s;
                    } else {
                        alert("Se ha producido un error al guardar");
                    }
                }
                _callAjax(data, success);
            }
        },
        //Cargar datos
        cargarJugadores() {
            var self = this;
            var data = { function: 'cargarJugadores' };
            function success(s) {
                var data = JSON.parse(s);
                self.tab_jugadores = [];
                data.forEach(function (f) {
                    self.tab_jugadores.push({
                        id: f[0],
                        doc: f[1],
                        nom: f[2],
                        ape: f[3],
                        gen: f[4],
                        eda: f[5],
                        tel: f[6],
                        jor: f[7],
                        eps: f[8],
                        cat: f[9],
                        pos: f[10],
                        per: f[11],
                        acu: f[12],
                        mat: f[13],
                        num: f[14],
                        sed: f[15]
                    });
                });
            }
            _callAjax(data, success);
        },
        cargarCategorias() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.categorias = [];
                data.forEach(function (f) {
                    self.categorias.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('categorias', success);
        },
        cargarPosiciones() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.posiciones = [];
                data.forEach(function (f) {
                    self.posiciones.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('posiciones', success);
        },
        cargarEps() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.eps = [];
                data.forEach(function (f) {
                    self.eps.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('eps', success);
        },
        cargarParentesco() {
            var self = this;

            function success(s) {
                var data = JSON.parse(s);
                self.parentesco = [];
                data.forEach(function (f) {
                    self.parentesco.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('parentesco', success);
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
        cargarJornadas() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.jornadas = [];
                data.forEach(f => {
                    self.jornadas.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("jornadas", success);
        },
        cargarClasificacion() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.clasificacion = [];
                data.forEach(f => {
                    self.clasificacion.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("clasificacion", success);
        },
        cargarListaEntrenadores() {
            var self = this;
            var data = { function: 'cargarListaEntrenadores' };
            function success(s) {
                var data = JSON.parse(s);
                self.entrenadores = [];
                data.forEach(function (f) {
                    self.entrenadores.push({
                        id: f[0],
                        nom: f[1],
                        ape: f[2],
                        car: f[3]
                    });
                });
            }
            _callAjax(data, success);
        },
        //Guardar datos
        guardarJugador(e) {
            e.preventDefault();
            var self = this;
            var fileSelect = document.getElementById('upload');
            var file = fileSelect.files;
            var data = {
                function: 'guardarJugador',
                url: null,
                tdo: this.f1_tdo,
                doc: this.f1_doc,
                nom: this.f1_nom,
                ape: this.f1_ape,
                gen: this.f1_gen,
                nac: this.f1_nac,
                cor: this.f1_cor,
                dir: this.f1_dir,
                tel: this.f1_tel,
                cat: this.f1_cat,
                pos: this.f1_pos,
                num: this.f1_num,
                per: this.f1_per,
                rh: this.f1_rh,
                col: this.f1_col,
                gra: this.f1_gra,
                jes: this.f1_jorEsc,
                pes: this.f1_pes,
                alt: this.f1_alt,
                tal: this.f1_tal,
                clu: this.f1_clu,
                eps: this.f1_eps,
                est: this.f1_est,
                jor: this.f1_jor,
                ent: this.f1_ent,
                cla: this.f1_cla,
                gru: this.f1_gru,
                ing: this.f1_ing,
                a1_nom: this.f1_a1_nom,
                a1_ape: this.f1_a1_ape,
                a1_tel: this.f1_a1_tel,
                a1_cor: this.f1_a1_cor,
                a1_par: this.f1_a1_par,
                a1_emp: this.f1_a1_emp,
                a1_pro: this.f1_a1_pro,
                a1_nac: this.f1_a1_nac,
                a2_nom: this.f1_a2_nom,
                a2_ape: this.f1_a2_ape,
                a2_tel: this.f1_a2_tel,
                a2_cor: this.f1_a2_cor,
                a2_par: this.f1_a2_par,
                a2_emp: this.f1_a2_emp,
                a2_pro: this.f1_a2_pro,
                a2_nac: this.f1_a1_nac,
                sed: this.f1_sed
            };
            function success(s) {
                if (s == "ok") {
                    _cerrarModal("#nuevoJugadorModal");
                    self.cargarJugadores();
                    alert("Jugador guardado exitosamente");
                    self.resetForm(1);
                } else {
                    alert("Se ha producido un error.");
                }
            }
            //Check type
            if (file.length > 0) {
                if (file[0].type.match('image.*')) {
                    data.url = file[0];
                    var cs = _callAjaxFile("guardarJugador", data);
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
        //Buscar datos
        buscarJugador(id) {
            var self = this;
            var data = { function: 'buscarJugador', id: id };
            function success(s) {
                var data = JSON.parse(s);
                self.resetForm(1);
                data.forEach(f => {
                    self.f1_id = f[0];
                    self.f1_tdo = f[1],
                    self.f1_doc = f[2];
                    self.f1_nom = f[3];
                    self.f1_ape = f[4];
                    self.f1_url = _host + f[5];
                    self.f1_url_old = f[5];
                    self.f1_gen = f[6];
                    self.f1_cor = f[8];
                    self.f1_dir = f[9];
                    self.f1_tel = f[10];
                    self.f1_rh = f[11];
                    self.f1_pes = f[12];
                    self.f1_alt = f[13];
                    self.f1_tal = f[14];
                    self.f1_col = f[15];
                    self.f1_gra = f[16];
                    self.f1_jorEsc = f[17];
                    self.f1_cat = f[18];
                    self.f1_pos = f[19];
                    self.f1_per = f[20];
                    self.f1_clu = f[21];
                    self.f1_eps = f[22];
                    self.f1_est = f[23];
                    self.f1_jor = f[24];
                    self.f1_ent = f[25];
                    self.f1_cla = f[27];
                    self.f1_gru = f[28];
                    /*Firefox Bug*/
                    /*setTimeout(() => {
                        self.f1_nac = f[7];
                    }, 200);*/
                    self.f1_nac = f[7];
                    self.f1_a_id = f[29];
                    self.f1_a1_nom = f[30];
                    self.f1_a1_ape = f[31];
                    self.f1_a1_tel = f[32];
                    self.f1_a1_cor = f[33];
                    self.f1_a1_par = f[34];
                    self.f1_a1_nac = f[35];
                    self.f1_a1_emp = f[36];
                    self.f1_a1_pro = f[37];
                    self.f1_a2_nom = f[38];
                    self.f1_a2_ape = f[39];
                    self.f1_a2_tel = f[40];
                    self.f1_a2_cor = f[41];
                    self.f1_a2_par = f[42];
                    self.f1_a2_nac = f[43];
                    self.f1_a2_emp = f[44];
                    self.f1_a2_pro = f[45];
                    self.f1_num = f[46];
                    self.f1_ing = f[47];
                    self.f1_sed = f[48];
                });
            }
            _callAjax(data, success);
        },
        //Actualizar datos
        actualizarJugador(e) {
            e.preventDefault();
            var fileSelect = document.getElementById('upload');
            var file = fileSelect.files;
            var self = this;
            var data = {
                function: 'actualizarJugador',
                id: this.f1_id,
                url: null,
                url_old: this.f1_url_old,
                tdo: this.f1_tdo,
                doc: this.f1_doc,
                nom: this.f1_nom,
                ape: this.f1_ape,
                gen: this.f1_gen,
                nac: this.f1_nac,
                cor: this.f1_cor,
                dir: this.f1_dir,
                tel: this.f1_tel,
                cat: this.f1_cat,
                pos: this.f1_pos,
                num: this.f1_num,
                per: this.f1_per,
                rh: this.f1_rh,
                col: this.f1_col,
                gra: this.f1_gra,
                jes: this.f1_jorEsc,
                pes: this.f1_pes,
                alt: this.f1_alt,
                tal: this.f1_tal,
                clu: this.f1_clu,
                eps: this.f1_eps,
                est: this.f1_est,
                jor: this.f1_jor,
                ent: this.f1_ent,
                cla: this.f1_cla,
                gru: this.f1_gru,
                ing: this.f1_ing,
                acu_id: this.f1_a_id,
                a1_nom: this.f1_a1_nom,
                a1_ape: this.f1_a1_ape,
                a1_tel: this.f1_a1_tel,
                a1_cor: this.f1_a1_cor,
                a1_par: this.f1_a1_par,
                a1_emp: this.f1_a1_emp,
                a1_pro: this.f1_a1_pro,
                a1_nac: this.f1_a1_nac,
                a2_nom: this.f1_a2_nom,
                a2_ape: this.f1_a2_ape,
                a2_tel: this.f1_a2_tel,
                a2_cor: this.f1_a2_cor,
                a2_par: this.f1_a2_par,
                a2_emp: this.f1_a2_emp,
                a2_pro: this.f1_a2_pro,
                a2_nac: this.f1_a2_nac,
                sed: this.f1_sed
            };
            function success(s) {
                if (s == "ok") {
                    _cerrarModal("#editarJugadorModal");
                    self.cargarJugadores();
                    self.resetForm(1);
                    alert("Jugador actualizado correctamente");
                } else {
                    alert("Hubo un error a actualizar");
                }
            }
            //Check type
            if (file.length > 0) {
                if (file[0].type.match('image.*')) {
                    data.url = file[0];
                    var cs = _callAjaxFile("actualizarJugador", data);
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
        eliminarJugador(jug, acu) {
            var c = confirm("¿Desea eliminar este jugador?");
            if (c) {
                var self = this;
                var data = { function: 'eliminarJugador', jug: jug, acu: acu };
                function success(s) {
                    if (s == "ok") {
                        alert("Jugador eliminado correctamente");
                        self.cargarJugadores();
                    } else {
                        alert("Hubo un error al eliminar");
                        self.cargarJugadores();
                    }
                }
                _callAjax(data, success);
            }
        },
        cargarTipoDocumento() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.tipdoc = [];
                data.forEach(f => {
                    self.tipdoc.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("tipdoc", success);
        },
        cargarRh() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.rh = [];
                data.forEach(f => {
                    self.rh.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("rh", success);
        },
        cargarGeneros() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.genero = [];
                data.forEach(f => {
                    self.genero.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("generos", success);
        },
        cargarPerfiles() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.perfiles = [];
                data.forEach(f => {
                    self.perfiles.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("perfiles", success);
        },
        cargarEstados() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.estados = [];
                data.forEach(f => {
                    self.estados.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            }
            _cargarLista("estados", success);
        }
    },
    mounted() {
        this.cargarJugadores();
        this.cargarCategorias();
        this.cargarTipoDocumento();
        this.cargarRh();
        this.cargarGeneros();
        this.cargarPosiciones();
        this.cargarEps();
        this.cargarEstados();
        this.cargarPerfiles();
        this.cargarJornadas();
        this.cargarListaEntrenadores();
        this.cargarClasificacion();
        this.cargarParentesco();
        this.cargarSedes();
    }
});
