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
        f1_gru: 0,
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
    methods: {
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
                    alert("Inscripción exitosa.");
                    location.href = '../';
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
    }, beforeMount() {
        this.cargarCategorias();
        this.cargarPosiciones();
        this.cargarEps();
        this.cargarJornadas();
        this.cargarParentesco();
        this.cargarTipoDocumento();
        this.cargarRh();
        this.cargarGeneros();
        this.cargarEstados();
        this.cargarPerfiles();
        this.cargarListaEntrenadores();
        this.cargarClasificacion();
        this.cargarSedes();
    },
})