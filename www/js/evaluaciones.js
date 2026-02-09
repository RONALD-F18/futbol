// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        // Toolbar
        tbinfo: 'evaluacion',
        tbinfo2: 'test',
        listas: [],
        // Tables
        tab_evaluaciones: [],
        tab_test: [],
        // Listas
        list_jugadores: [],
        list_sedes: [],
        list_entrenadores: [],
        list_periodos: [],
        list_indicadores: [],
        list_categorias: [],
        sedes_global: [],
        // Formulario
        f1_id: '',
        f1_jug: '',
        f1_ent: '',
        f1_per: '',
        f1_fec: '',
        f1_mod: '',
        f1_sed: '',
        f1_obj: '',
        f1_e11: '',
        f1_e12: '',
        f1_e13: '',
        f1_e21: '',
        f1_e22: '',
        f1_e23: '',
        f1_e31: '',
        f1_e32: '',
        f1_e33: '',
        f1_e41: '',
        f1_e42: '',
        f1_e43: '',
        f1_e51: '',
        f1_e52: '',
        f1_e53: '',
        f1_e61: '',
        f1_e62: '',
        f1_e63: '',
        f1_tal1: '',
        f1_tal2: '',
        f1_pes1: '',
        f1_pes2: '',
        f1_imc1: '',
        f1_imc2: '',
        f1_tes1: '',
        f1_tes2: '',
        f1_rec: '',
        f1_obs: '',
        f1_pue: '',
        f1_file: null,
        f1_file2: null,
        f1_sed_glo: '',
        url: '',
        url2: '',
        btn: false,
        // Other
        componentes: ['COGNITIVO', 'CONDICIONAL', 'COORDINATIVO', 'EMOCIONAL', 'SOCIO AFECTIVO', 'COMPLEMENTARIO'],
        f2_id: '',
        f2_for: '',
        f2_jug: '',
        f2_cat: '',
        f2_fec: '',
        f2_parq: '',
        f2_pes: '',
        f2_eda: '',
        f2_tal: '',
        f2_imc: '',
        f2_pesi: '',
        f2_cla: '',
        f2_tom1: '',
        f2_tom2: '',
        f2_med: '',
        f2_fcr: '',
        f2_fcm: '',
        f2_equ_t1: '',
        f2_equ_t2: '',
        f2_vel1_t1: '',
        f2_vel1_t2: '',
        f2_vel2_t1: '',
        f2_vel2_t2: '',
        f2_agi_t1: '',
        f2_agi_t2: '',
        f2_fue_t1: '',
        f2_res1_niv: '',
        f2_res1_seg: '',
        f2_res2_ppm1: '',
        f2_res2_ppm2: '',
        f2_res2_calc: '',
        f22_equ: '',
        f22_vel_t1: '',
        f22_vel_t2: '',
        f22_fle_t1: '',
        f22_fle_t2: '',
        f22_fue1_t1: '',
        f22_fue1_t2: '',
        f22_fue2_t1: '',
        f22_fue2_t2: '',
        f22_res1_t1: '',
        f22_res1_t2: '',
        f22_res2_t1: '',
        f22_res2_t2: '',
        f22_res3_t1: '',
        f22_res3_t2: '',
        f22_res4_t1: '',
        f22_res4_t2: '',
        f22_ana_t1: '',
        f22_ana_t2: '',
        f22_aer: '',
        // Tmp
        gen_val: 0,
        gen: '',
        global_sede: (rol!=2&&rol!=4)?'':-1,
    },
    computed: {
        // Toolbar
        toolbarInfo() {
            return this.tbinfo + _wordPlurar(this.tab_evaluaciones.length, 'es').toString();
        },
        toolbarInfo2() {
            return this.tbinfo2 + _wordPlurar(this.tab_test.length, '').toString();
        },
        genero() {
            var tmp = this.list_jugadores.filter(j => {
                return j.id === this.f2_jug
            });
            if (tmp.length > 0) {
                var gen = tmp[0].gen;
                if (gen == 1) {
                    this.gen_val = 220;
                    return "Hombre 220  -";
                } else {
                    this.gen_val = 210;
                    return "Mujer 210  -";
                }

            } else {
                this.gen_val = 0;
                return 'Sel. Jugador...';
            }

        }
    },
    methods: {
        resetForm() {
            this.f1_id = '';
            this.f1_jug = '';
            this.f1_ent = '';
            this.f1_per = '';
            this.f1_fec = '';
            this.f1_mod = '';
            this.f1_sed = '';
            this.f1_obj = '';
            this.f1_e11 = '';
            this.f1_e12 = '';
            this.f1_e13 = '';
            this.f1_e21 = '';
            this.f1_e22 = '';
            this.f1_e23 = '';
            this.f1_e31 = '';
            this.f1_e32 = '';
            this.f1_e33 = '';
            this.f1_e41 = '';
            this.f1_e42 = '';
            this.f1_e43 = '';
            this.f1_e51 = '';
            this.f1_e52 = '';
            this.f1_e53 = '';
            this.f1_e61 = '';
            this.f1_e62 = '';
            this.f1_e63 = '';
            this.f1_tal1 = '';
            this.f1_tal2 = '';
            this.f1_pes1 = '';
            this.f1_pes2 = '';
            this.f1_imc1 = '';
            this.f1_imc2 = '';
            this.f1_tes1 = '';
            this.f1_tes2 = '';
            this.f1_rec = '';
            this.f1_obs = '';
            this.f1_pue = '';
            this.f1_file = null;
            this.f1_file2 = null;
            document.getElementById("form1").reset();
            /*const input = this.$refs.fileInput;
            input.type = 'text';
            input.type = 'file';*/
            this.btn = false;
        },
        resetForm2() {
            this.f2_id = '';
            this.f2_for = '';
            this.f2_jug = '';
            this.f2_cat = '';
            this.f2_fec = '';
            this.f2_parq = '';
            this.f2_pes = '';
            this.f2_eda = '';
            this.f2_tal = '';
            this.f2_imc = '';
            this.f2_pesi = '';
            this.f2_cla = '';
            this.f2_tom1 = '';
            this.f2_tom2 = '';
            this.f2_med = '';
            this.f2_fcr = '';
            this.f2_fcm = '';
            this.f2_equ_t1 = '';
            this.f2_equ_t2 = '';
            this.f2_vel1_t1 = '';
            this.f2_vel1_t2 = '';
            this.f2_vel2_t1 = '';
            this.f2_vel2_t2 = '';
            this.f2_agi_t1 = '';
            this.f2_agi_t2 = '';
            this.f2_fue_t1 = '';
            this.f2_res1_niv = '';
            this.f2_res1_seg = '';
            this.f2_res2_ppm1 = '';
            this.f2_res2_ppm2 = '';
            this.f2_res2_calc = '';
            this.f22_equ = '';
            this.f22_vel_t1 = '';
            this.f22_vel_t2 = '';
            this.f22_fle_t1 = '';
            this.f22_fle_t2 = '';
            this.f22_fue1_t1 = '';
            this.f22_fue1_t2 = '';
            this.f22_fue2_t1 = '';
            this.f22_fue2_t2 = '';
            this.f22_res1_t1 = '';
            this.f22_res1_t2 = '';
            this.f22_res2_t1 = '';
            this.f22_res2_t2 = '';
            this.f22_res3_t1 = '';
            this.f22_res3_t2 = '';
            this.f22_res4_t1 = '';
            this.f22_res4_t2 = '';
            this.f22_ana_t1 = '';
            this.f22_ana_t2 = '';
            this.f22_aer = '';
            // Tmp
            this.gen_val = 0,
                this.gen = ''
            document.getElementById("form1").reset();
        },
        onFileChange(e) {
            const file = e.target.files[0];
            this.f1_file = file;
        },
        onFileChange2(e) {
            const file = e.target.files[0];
            this.f1_file2 = file;
        },
        cargarEvaluaciones() {
            var self = this;
            var data = {
                function: 'cargarEvaluaciones',
                sed: this.global_sede
            };
            function success(s) {
                var data = JSON.parse(s);
                self.tab_evaluaciones = [];
                data.forEach(f => {
                    self.tab_evaluaciones.push({
                        id: f[0],
                        doc: f[1],
                        nom: f[2],
                        ape: f[3],
                        fec: f[4],
                        cat: f[5],
                        sed: f[6]
                    });
                });
            }
            _callAjax(data, success);
        },
        guardarEvaluacion(e) {
            e.preventDefault();
            this.btn = true;
            var self = this;
            var data = {
                'function': 'guardarEvaluacion',
                jug: this.f1_jug,
                ent: this.f1_ent,
                per: this.f1_per,
                fec: this.f1_fec,
                mod: this.f1_mod,
                sed: this.f1_sed,
                obj: this.f1_obj,
                e11: this.f1_e11,
                e12: this.f1_e12,
                e13: this.f1_e13,
                e21: this.f1_e21,
                e22: this.f1_e22,
                e23: this.f1_e23,
                e31: this.f1_e31,
                e32: this.f1_e32,
                e33: this.f1_e33,
                e41: this.f1_e41,
                e42: this.f1_e42,
                e43: this.f1_e43,
                e51: this.f1_e51,
                e52: this.f1_e52,
                e53: this.f1_e53,
                e61: this.f1_e61,
                e62: this.f1_e62,
                e63: this.f1_e63,
                tal1: this.f1_tal1,
                tal2: this.f1_tal2,
                pes1: this.f1_pes1,
                pes2: this.f1_pes2,
                imc1: this.f1_imc1,
                imc2: this.f1_imc2,
                tes1: this.f1_tes1,
                tes2: this.f1_tes2,
                rec: this.f1_rec,
                obs: this.f1_obs,
                pue: this.f1_pue,
                fil: this.f1_file,
                fil2: this.f1_file2,
                sed_glo: this.f1_sed_glo
            };
            function success(s) {
                self.btn = false;
                console.log(s);
                if (s == 'ok') {
                    alert('Evaluación guardada correctamente');
                    _cerrarModal('#nuevaEvaluacionModal');
                    self.cargarEvaluaciones();
                } else {
                    alert('Hubo un error al guardar');
                }
            }
            var cs = _callAjaxFile("guardarEvaluacion", data);
            cs.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    success(this.responseText);
                }
            }
        },
        actualizarEvaluacion(e) {
            e.preventDefault();
            var self = this;
            this.btn = true;
            var data = {
                function: 'actualizarEvaluacion',
                id: this.f1_id,
                jug: this.f1_jug,
                ent: this.f1_ent,
                per: this.f1_per,
                fec: this.f1_fec,
                mod: this.f1_mod,
                sed: this.f1_sed,
                obj: this.f1_obj,
                e11: this.f1_e11,
                e12: this.f1_e12,
                e13: this.f1_e13,
                e21: this.f1_e21,
                e22: this.f1_e22,
                e23: this.f1_e23,
                e31: this.f1_e31,
                e32: this.f1_e32,
                e33: this.f1_e33,
                e41: this.f1_e41,
                e42: this.f1_e42,
                e43: this.f1_e43,
                e51: this.f1_e51,
                e52: this.f1_e52,
                e53: this.f1_e53,
                e61: this.f1_e61,
                e62: this.f1_e62,
                e63: this.f1_e63,
                tal1: this.f1_tal1,
                tal2: this.f1_tal2,
                pes1: this.f1_pes1,
                pes2: this.f1_pes2,
                imc1: this.f1_imc1,
                imc2: this.f1_imc2,
                tes1: this.f1_tes1,
                tes2: this.f1_tes2,
                rec: this.f1_rec,
                obs: this.f1_obs,
                pue: this.f1_pue,
                fil: this.f1_file,
                fil2: this.f1_file2,
                sed_glo: this.f1_sed_glo
            };
            function success(s) {
                self.btn = false;
                if (s == "ok") {
                    alert('Evaluación actualizada correctamente');
                    _cerrarModal('#editarEvaluacionModal');
                    self.cargarEvaluaciones();
                } else {
                    alert('Hubo un error al guardar');
                }
            }

            var cs = _callAjaxFile("actualizarEvaluacion", data);
            cs.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    success(this.responseText);
                }
            }
        },
        cargarJugadores() {
            var self = this;
            var data = {
                function: 'cargarJugadoresEvaluaciones'
            };
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.list_jugadores.push({
                        id: f[0],
                        doc: f[1],
                        nom: f[2],
                        ape: f[3],
                        gen: f[4]
                    });
                });
            }
            _callAjax(data, success);
        },
        cargarSedes() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.list_sedes.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            };
            _cargarLista('sedes', success);
        },
        cargarEntrenadores() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.list_entrenadores.push({
                        id: f[0],
                        nom: f[1],
                        ape: f[2]
                    });
                });
            };
            _cargarLista('entrenadores', success);
        },
        cargarPeriodos() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.list_periodos.push({
                        id: f[0],
                        nom: f[1]
                    });
                });
            };
            _cargarLista('periodos', success);
        },
        cargarIndicadores() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.list_indicadores.push({
                        id: f[0],
                        nom: f[1],
                        com: f[2]
                    });
                });
            };
            _cargarLista('indicadores', success);
        },
        buscarEvaluacion(id) {
            this.resetForm();
            var self = this;
            var data = {
                function: 'buscarEvaluacion',
                id: id
            };
            function success(s) {
                var d = JSON.parse(s)[0];
                self.f1_id = d[0];
                self.f1_jug = d[1];
                self.f1_ent = d[2];
                self.f1_per = d[3];
                self.f1_mod = d[4];
                self.f1_fec = d[5];
                self.f1_obj = d[6];
                self.f1_sed = d[7];
                self.f1_e11 = d[8];
                self.f1_e12 = d[9];
                self.f1_e13 = d[10];
                self.f1_e21 = d[11];
                self.f1_e22 = d[12];
                self.f1_e23 = d[13];
                self.f1_e31 = d[14];
                self.f1_e32 = d[15];
                self.f1_e33 = d[16];
                self.f1_e41 = d[17];
                self.f1_e42 = d[18];
                self.f1_e43 = d[19];
                self.f1_e51 = d[20];
                self.f1_e52 = d[21];
                self.f1_e53 = d[22];
                self.f1_e61 = d[23];
                self.f1_e62 = d[24];
                self.f1_e63 = d[25];
                self.f1_tal1 = d[26];
                self.f1_tal2 = d[27];
                self.f1_pes1 = d[28];
                self.f1_pes2 = d[29];
                self.f1_imc1 = d[30];
                self.f1_imc2 = d[31];
                self.f1_tes1 = d[32];
                self.f1_tes2 = d[33];
                self.f1_rec = d[34];
                self.f1_obs = d[35];
                self.f1_pue = d[36];
                self.url = _host + d[37];
                self.url2 = _host + d[38];
                self.f1_sed_glo = d[39];
                self.cargarTest();
            };
            _callAjax(data, success);

        },
        eliminarEvaluacion(id) {
            var self = this;
            var c = confirm('Si existen registros que dependan de este pasaran a estado “indefinido” y deberán ser actualizados manualmente.\n¿Desea eliminar esta evaluación?');
            if (c) {
                var data = {
                    function: 'eliminarEvaluacion',
                    id: id
                };
                function success(s) {
                    if (s == "ok") {
                        alert('Evaluación eliminada correctamente');
                        self.cargarEvaluaciones();
                    } else {
                        alert('Se ha producido un error');
                    }
                }
                _callAjax(data, success);
            }
        },
        eliminarArchivo(f) {
            var self = this;
            var tmpRut = '';
            if (f == 1) {
                tmpRut = this.url.replace(_host, '');
            } else if (f == "") {
                tmpRut = this.url2.replace(_host, '');
            }

            var data = {
                function: 'eliminarArchivoEvaluacion',
                id: this.f1_id,
                rut: tmpRut,
                url: f
            };

            function success(s) {
                if (s == 'ok') {
                    if (f == 1) {
                        self.url = '';
                    } else if (f == 2) {
                        self.url2 = '';
                    }
                    alert('Archivo eliminado correctamente');
                } else {
                    alert('Error al eliminar el archivo');
                }
            }

            _callAjax(data, success);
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
        guardarTest(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'guardarTest',
                eva: this.f1_id,
                jug: this.f2_jug,
                cat: this.f2_cat,
                for: this.f2_for,
                fec: this.f2_fec,
                parq: this.f2_parq,
                pes: this.f2_pes,
                eda: this.f2_eda,
                tal: this.f2_tal,
                imc: this.f2_imc,
                pesi: this.f2_pesi,
                cla: this.f2_cla,
                tom1: this.f2_tom1,
                tom2: this.f2_tom2,
                med: this.f2_med,
                fcr: this.f2_fcr,
                fcm: this.f2_fcm,
                equ_t1: this.f2_equ_t1,
                equ_t2: this.f2_equ_t2,
                vel1_t1: this.f2_vel1_t1,
                vel1_t2: this.f2_vel1_t2,
                vel2_t1: this.f2_vel2_t1,
                vel2_t2: this.f2_vel2_t2,
                agi_t1: this.f2_agi_t1,
                agi_t2: this.f2_agi_t2,
                fue_t1: this.f2_fue_t1,
                res1_t1: this.f2_res1_niv,
                res1_t2: this.f2_res1_seg,
                res2_t1: this.f2_res2_ppm1,
                res2_t2: this.f2_res2_ppm2,
                res2_cal: this.f2_res2_calc,
                d2_equ: this.f22_equ,
                d2_vel_t1: this.f22_vel_t1,
                d2_vel_t2: this.f22_vel_t2,
                d2_fle_t1: this.f22_fle_t1,
                d2_fle_t2: this.f22_fle_t2,
                d2_fue1_t1: this.f22_fue1_t1,
                d2_fue1_t2: this.f22_fue1_t2,
                d2_fue2_t1: this.f22_fue2_t1,
                d2_fue2_t2: this.f22_fue2_t2,
                d2_res1_t1: this.f22_res1_t1,
                d2_res1_t2: this.f22_res1_t2,
                d2_res2_t1: this.f22_res2_t1,
                d2_res2_t2: this.f22_res2_t2,
                d2_res3_t1: this.f22_res3_t1,
                d2_res3_t2: this.f22_res3_t2,
                d2_res4_t1: this.f22_res4_t1,
                d2_res4_t2: this.f22_res4_t2,
                d2_ana_t1: this.f22_ana_t1,
                d2_ana_t2: this.f22_ana_t2,
                d2_aer: this.f22_aer
            };
            function success(s) {
                console.log(s);
                if (s == "ok") {
                    alert('Test guardado correctamente');
                    _cerrarModal('#nuevoTestModal');
                    self.cargarTest();
                } else {
                    alert('Hubo un error al guardar');
                }
            }
            _callAjax(data, success);
        },
        cargarTest() {
            var self = this;
            var data = {
                function: 'cargarTest',
                id: this.f1_id
            };
            function success(s) {
                var data = JSON.parse(s);
                self.tab_test = [];
                data.forEach(function (f) {
                    self.tab_test.push({
                        id: f[0],
                        fec: f[1]
                    });
                })
            };
            _callAjax(data, success);
        },
        buscarTest(id) {
            var self = this;
            var data = {
                function: 'buscarTest',
                id: id
            };
            function success(s){
                console.log(s);
                var d = JSON.parse(s)[0];
                self.f2_id= d[0];
                self.f2_for= d[4];
                self.f2_jug= d[2];
                self.f2_cat= d[3];
                self.f2_fec= d[5];
                self.f2_parq= d[6];
                self.f2_pes= d[7];
                self.f2_eda= d[8];
                self.f2_tal= d[9];
                self.f2_imc= d[10];
                self.f2_pesi= d[11];
                self.f2_cla= d[12];
                self.f2_tom1= d[13];
                self.f2_tom2= d[14];
                self.f2_med= d[15];
                self.f2_fcr= d[16];
                self.f2_fcm= d[17];
                self.f2_equ_t1= d[18];
                self.f2_equ_t2= d[19];
                self.f2_vel1_t1= d[20];
                self.f2_vel1_t2= d[21];
                self.f2_vel2_t1= d[22];
                self.f2_vel2_t2= d[23];
                self.f2_agi_t1= d[24];
                self.f2_agi_t2= d[25];
                self.f2_fue_t1= d[26];
                self.f2_res1_niv= d[27];
                self.f2_res1_seg= d[28];
                self.f2_res2_ppm1= d[29];
                self.f2_res2_ppm2= d[30];
                self.f2_res2_calc= d[31];
                self.f22_equ= d[32];
                self.f22_vel_t1= d[33];
                self.f22_vel_t2= d[34];
                self.f22_fle_t1= d[35];
                self.f22_fle_t2= d[36];
                self.f22_fue1_t1= d[37];
                self.f22_fue1_t2= d[38];
                self.f22_fue2_t1= d[39];
                self.f22_fue2_t2= d[40];
                self.f22_res1_t1= d[41];
                self.f22_res1_t2= d[42];
                self.f22_res2_t1= d[43];
                self.f22_res2_t2= d[44];
                self.f22_res3_t1= d[45];
                self.f22_res3_t2= d[46];
                self.f22_res4_t1= d[47];
                self.f22_res4_t2= d[48];
                self.f22_ana_t1= d[49];
                self.f22_ana_t2= d[50];
                self.f22_aer= d[51];
            }

            _callAjax(data, success);
        },
        actualizarTest(e) {
            e.preventDefault();
            var self = this;
            var data = {
                function: 'actualizarTest',
                id: this.f2_id,
                eva: this.f1_id,
                jug: this.f2_jug,
                cat: this.f2_cat,
                for: this.f2_for,
                fec: this.f2_fec,
                parq: this.f2_parq,
                pes: this.f2_pes,
                eda: this.f2_eda,
                tal: this.f2_tal,
                imc: this.f2_imc,
                pesi: this.f2_pesi,
                cla: this.f2_cla,
                tom1: this.f2_tom1,
                tom2: this.f2_tom2,
                med: this.f2_med,
                fcr: this.f2_fcr,
                fcm: this.f2_fcm,
                equ_t1: this.f2_equ_t1,
                equ_t2: this.f2_equ_t2,
                vel1_t1: this.f2_vel1_t1,
                vel1_t2: this.f2_vel1_t2,
                vel2_t1: this.f2_vel2_t1,
                vel2_t2: this.f2_vel2_t2,
                agi_t1: this.f2_agi_t1,
                agi_t2: this.f2_agi_t2,
                fue_t1: this.f2_fue_t1,
                res1_t1: this.f2_res1_niv,
                res1_t2: this.f2_res1_seg,
                res2_t1: this.f2_res2_ppm1,
                res2_t2: this.f2_res2_ppm2,
                res2_cal: this.f2_res2_calc,
                d2_equ: this.f22_equ,
                d2_vel_t1: this.f22_vel_t1,
                d2_vel_t2: this.f22_vel_t2,
                d2_fle_t1: this.f22_fle_t1,
                d2_fle_t2: this.f22_fle_t2,
                d2_fue1_t1: this.f22_fue1_t1,
                d2_fue1_t2: this.f22_fue1_t2,
                d2_fue2_t1: this.f22_fue2_t1,
                d2_fue2_t2: this.f22_fue2_t2,
                d2_res1_t1: this.f22_res1_t1,
                d2_res1_t2: this.f22_res1_t2,
                d2_res2_t1: this.f22_res2_t1,
                d2_res2_t2: this.f22_res2_t2,
                d2_res3_t1: this.f22_res3_t1,
                d2_res3_t2: this.f22_res3_t2,
                d2_res4_t1: this.f22_res4_t1,
                d2_res4_t2: this.f22_res4_t2,
                d2_ana_t1: this.f22_ana_t1,
                d2_ana_t2: this.f22_ana_t2,
                d2_aer: this.f22_aer
            };
            function success(s) {
                console.log(s);
                if (s == "ok") {
                    alert('Test actualizado correctamente');
                    _cerrarModal('#editarTestModal');
                    self.cargarTest();
                } else {
                    alert('Hubo un error al actualizar');
                }
            }
            _callAjax(data, success);
        },
        eliminarTest(id) {
            var self = this;
            var c = confirm('Si existen registros que dependan de este pasaran a estado “indefinido” y deberán ser actualizados manualmente.\n¿Desea eliminar este test?');
            if (c) {
                var data = {
                    function: 'eliminarTest',
                    id: id
                };
                function success(s) {
                    if (s == "ok") {
                        alert('Test eliminado correctamente');
                        self.cargarTest();
                    } else {
                        alert('Se ha producido un error');
                    }
                }
                _callAjax(data, success);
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
        this.cargarEvaluaciones();
        this.cargarJugadores();
        this.cargarSedes();
        this.cargarSedesGlobal();
        this.cargarEntrenadores();
        this.cargarPeriodos();
        this.cargarIndicadores();
        this.cargarCategorias();
    }
});
