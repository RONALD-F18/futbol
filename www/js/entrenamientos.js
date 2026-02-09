// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        y: (new Date()).getFullYear(),
        tab_informes: [],
        list_categorias: [],
        list_años: [],
        f1_inf: '',
        f1_fic: '',
        f1_cic: '',
        f1_cat: '',
        f1_per: '',
        f1_fec: '',
        f1_sem: '',
        f1_componentes: [
            { id: null, nom: 'Inicial', des: '', tie: '', por: '', url: '' },
            { id: null, nom: 'Central', des: '', tie: '', por: '', url: '' },
            { id: null, nom: 'Final', des: '', tie: '', por: '', url: '' }
        ],
        f1_obs: '',
        f1_materiales: '',
        f1_obj: '',
        f1_file: null,
        f1_file2: null,
        url: '',
        url2: '',
        btn: false,
        anio: (new Date()).getFullYear(),
        global_sede: (rol != 2 && rol != 4) ? '' : -1,
        sedes_global: []
    },
    computed: {
        informes() {
            var self = this;
            return this.tab_informes.filter(function (item) {
                return item.fec.substring(0, 4) == self.anio.toString();
            });
        }
    },
    methods: {
        start() {
            // Generar años dinámicamente desde el año actual hacia atrás hasta 2019
            for (let i = this.y; i >= 2019; i--) {
                this.list_años.push({
                    id: i,
                    nom: i
                });
            }
            this.anio = this.y;
        },
        resetForm() {
            this.f1_fic = '';
            this.f1_cic = '';
            this.f1_cat = '';
            this.f1_per = '';
            this.f1_fec = '';
            this.f1_sem = '';
            this.f1_componentes = [
                { id: null, nom: 'Inicial', des: '', tie: '', por: '', url: '' },
                { id: null, nom: 'Central', des: '', tie: '', por: '', url: '' },
                { id: null, nom: 'Final', des: '', tie: '', por: '', url: '' }
            ];
            this.f1_obs = '';
            this.f1_materiales = '';
            this.f1_obj = '';
            this.f1_file = null;
            this.f1_file2 = null;
            this.url = '';
            this.url2 = '';
            document.getElementById("form1").reset();
            const input = this.$refs.fileInput;
            input.type = 'text';
            input.type = 'file';
            this.btn = false;
        },
        onFileChange(e) {
            const file = e.target.files[0];
            this.f1_file = file;
        },
        onFileChange2(e) {
            const file = e.target.files[0];
            this.f1_file2 = file;
        },
        cargarInformes() {
            var self = this;
            var data = { function: 'cargarInformesEntrenamientos', id: 0, sed: this.global_sede };
            function success(s) {
                var data = JSON.parse(s);
                self.tab_informes = [];
                data.forEach(f => {
                    self.tab_informes.push({
                        id: f[0],
                        cat: f[1],
                        sem: f[6],
                        fic: f[2],
                        cic: f[3],
                        per: f[4],
                        fec: f[5],
                        est: (f[8] == 0) ? 'Pendiente de revisión' : 'Aprobado'
                    })
                });
            }
            _callAjax(data, success);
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
        cargarCategorias() {
            var self = this;
            var data = { function: 'cargarCategorias' };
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
            _callAjax(data, success);
        },
        guardarInforme(e) {
            e.preventDefault();
            this.btn = true;
            var self = this;
            var data = {
                function: 'guardarInforme',
                cat: this.f1_cat,
                fic: this.f1_fic,
                cic: this.f1_cic,
                per: this.f1_per,
                fec: this.f1_fec,
                sem: this.f1_sem,
                obs: this.f1_obs,
                mat: this.f1_materiales,
                com: JSON.stringify(this.f1_componentes),
                obj: this.f1_obj,
                fil: this.f1_file,
                fil2: this.f1_file2
            };
            function success(s) {
                if (s == "ok") {
                    alert("Informe guardado correctamente");
                    _cerrarModal("#nuevoInformeModal");
                    self.cargarInformes();
                } else {
                    this.btn = false;
                    alert("Hubo un error al guardar info(" + s + ")");
                }
            }
            var cs = _callAjaxFile("guardarFuncionario", data);
            cs.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    success(this.responseText);
                }
            }
        },
        cargarInforme(id) {
            this.resetForm();
            var self = this;
            var data = { function: 'cargarInforme', id: id };
            function success(s) {
                var d = JSON.parse(s);
                self.f1_inf = id;
                self.f1_cat = d[10];
                self.f1_fec = d[4];
                self.f1_sem = d[3];
                self.f1_fic = d[5];
                self.f1_cic = d[6];
                self.f1_per = d[7];
                self.f1_obs = d[8];
                self.f1_materiales = d[9];
                self.f1_obj = d[11];
                self.url = _host + d[13];
                self.url2 = _host + d[14];
            }
            _callAjax(data, success);
            this.cargarComponentesInforme(id);
        },
        cargarComponentesInforme(id) {
            var self = this;
            var data = { function: 'cargarComponentesInforme', id: id };
            function success(s) {
                var d = JSON.parse(s);
                self.f1_componentes = [];
                d.forEach(f => {
                    self.f1_componentes.push({
                        id: f[5],
                        nom: f[0],
                        des: f[1],
                        tie: f[2],
                        por: f[3],
                        url: f[4]
                    });
                });
            }
            _callAjax(data, success);
        },
        actualizarInforme(e) {
            e.preventDefault();
            this.btn = true;
            var self = this;
            var data = {
                function: 'actualizarInforme',
                id: this.f1_inf,
                cat: this.f1_cat,
                fic: this.f1_fic,
                cic: this.f1_cic,
                per: this.f1_per,
                fec: this.f1_fec,
                sem: this.f1_sem,
                obs: this.f1_obs,
                mat: this.f1_materiales,
                com: JSON.stringify(this.f1_componentes),
                obj: this.f1_obj,
                fil: this.f1_file,
                fil2: this.f1_file2
            };
            function success(s) {
                if (s == "ok") {
                    alert("Informe actualizado correctamente");
                    _cerrarModal("#editarInformeModal");
                    self.cargarInformes();
                } else {
                    this.btn = false;
                    alert("Hubo un error al actualizar");
                }
            }
            var cs = _callAjaxFile("guardarFuncionario", data);
            cs.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    success(this.responseText);
                }
            }
        },
        eliminarInforme(id) {
            var self = this;
            var c = confirm("¿Desea eliminar este informe?");
            if (c) {
                var data = { function: 'eliminarInforme', id: id };
                function success(s) {
                    if (s == 'ok') {
                        alert("Informe eliminado corrrectamente");
                        self.cargarInformes();
                    } else {
                        alert("Hubo un error al eliminar");
                    }
                }
                _callAjax(data, success);
            }
        }
    },
    mounted() {
        this.start();
        this.cargarInformes();
        this.cargarCategorias();
        this.cargarSedesGlobal();
    },
});