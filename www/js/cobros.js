// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        //Vars
        y: (new Date()).getFullYear(),
        m: (new Date()).getMonth(),
        loading: false,
        //Tablas
        tab_cobros: [],
        años: [],
        //Listas
        list_cargos: [],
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
        list_cantidades: [],
        list_categorias: [],
        list_conceptos: [],
        list_sedes: [],
        list_formas_pago: [],
        /*busqueda*/
        q1: "",
        q2: "",
        q3: "",
        q4: "",
        q5: "",
        /*informacion*/
        resumen: { total: 0, cobros: 0, pagados: 0, pendientes: 0, omitidos: 0, total_pag: 0, total_pen: 0 },
        /*Formularios */
        total_old: 0,
        total_new: 0,
        f1_mes: "",
        f2_fac: "",
        f2_omitido: false,
        f2_id: "",
        f2_idx: "",
        f2_doc: "",
        f2_nom: "",
        f2_cat: "",
        f2_est: "",
        f2_detalles_old: [],
        f2_detalles_old_copy: [],
        f2_detalles_new: [],
        f2_sede: '',
        f1_año: "",
    },
    computed: {
        total() {
            var tn = 0;
            if (!this.f2_omitido) {
                //New
                this.f2_detalles_old.forEach(f => {
                    tn += f.tot;
                });
                //New
                this.f2_detalles_new.forEach(f => {
                    tn += f.tot;
                });
            }
            this.total_new = tn;
            return tn;
        },
        estado() {
            var est = "Omitido";
            var len1 = this.f2_detalles_old.length;
            var len2 = this.f2_detalles_new.length;
            var pe = 0;
            var pa = 0;
            this.f2_detalles_old.forEach(f => {
                if (f.est == 2) {
                    pa++;
                } else if (f.est == 1) {
                    pe++;
                }
            });
            this.f2_detalles_new.forEach(f => {
                if (f.est == 2) {
                    pa++;
                } else if (f.est == 1) {
                    pe++;
                }
            });

            var len = len1 + len2;
            if (this.f2_omitido == true) {
                est = "Omitido";
            } else if (this.f2_omitido == false && len == 0) {
                est = "Pendiente";
            } else if (pe == len && len > 0) {
                est = "Pendiente";
            } else if (pa == len && len > 0) {
                est = "Pagado";
            } else if (pe > 0) {
                est = "Pendiente";
            }
            return est;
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
            this.q1 = this.f1_año = this.y;
            this.q2 = this.f1_mes = this.m + 1;

            for (let i = 1; i <= 50; i++) {
                this.list_cantidades.push({
                    id: i,
                    nom: i
                });
            }
        },
        filt() {
            this.filter = !this.filter;
        },
        agregar() {
            this.f2_detalles_new.push({
                id: 1, tip: "", des: "", can: 1, val: null, est: 2, tot: 0, act: "Hoy", for: ''
            });
        },
        remover_old(i) {
            var self = this;
            var c = confirm("¿Desea eliminar este detalle del cobro?");
            if (c) {
                //Del db
                var id = this.f2_detalles_old[i].id;
                var data = {
                    function: 'eliminarDetalle',
                    id: id
                };
                function success(s) {
                    if (s == "ok") {
                        self.f2_detalles_old.splice(i, 1);
                        setTimeout(() => {
                            self.guardarFactura();
                        }, 250);
                    } else {
                        alert("Se ha producido un error");
                    }
                }
                _callAjax(data, success);
            }
        },
        remover_new(i) {
            this.f2_detalles_new.splice(i, 1);
        },
        cargarConceptos() {
            var self = this;
            function success(s) {
                var data = JSON.parse(s);
                self.list_conceptos = [];
                data.forEach(f => {
                    self.list_conceptos.push({
                        id: f[0],
                        nom: f[1],
                        cod: f[3]
                    });
                });
            }
            _cargarLista('conceptos', success);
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
        cargarAñosCobros() {
            var self = this;
            var data = { function: 'cargarAñosCobros' };
            function success(s) {
                var data = JSON.parse(s);
                self.años = [];
                data.forEach(function (f) {
                    self.años.push({
                        id: f[0],
                        nom: f[0],
                    });
                });
            }
            _callAjax(data, success);
        },
        cargarCobros() {
            var self = this;
            var data = { function: 'cargarCobros', año: this.q1, mes: this.q2, tip: this.q3, cat: this.q4, sed: this.q5 };
            function success(s) {
                var data = JSON.parse(s);

                self.tab_cobros = [];
                data.forEach(function (f) {
                    self.tab_cobros.push({
                        id: f[0],
                        doc: f[1],
                        nom: f[2],
                        ape: f[3],
                        reg: f[4],
                        tot: f[5],
                        est: f[6],
                        cat: f[7],
                        cla: f[8],
                        hab: f[9],
                        sed: f[10]
                    });
                });
            }
            _callAjax(data, success);
            this.cargarResumen();
        },
        guardarCobro(e) {
            e.preventDefault();
            var self = this;
            var data = { function: 'guardarCobro', año: this.q1, mes: this.f1_mes };
            function success(s) {
                if (s == "ok") {
                    alert("El cobro se ha creado correctamente.");
                    _cerrarModal("#nuevoCobroModal");
                    self.cargarAñosCobros();
                    self.cargarCobros();
                } else if (s = "ya existe") {
                    alert("El cobro ya existe, no se puede crear nuevamente.");
                } else {
                    _cerrarModal("#nuevoCobroModal");
                    alert("Hubo un error al crear el cobro.")
                }
            }
            _callAjax(data, success);
        },
        cargarFactura(id, idx) {
            this.loading = true;
            this.f2_detalles_old = [];
            this.f2_detalles_old_copy = [];
            this.f2_detalles_new = [];
            this.f2_fac = id;
            this.f2_idx = idx;
            this.f2_doc = this.tab_cobros[idx].doc;
            this.f2_nom = this.tab_cobros[idx].nom + " " + this.tab_cobros[idx].ape
            this.f2_cat = this.tab_cobros[idx].cat;
            this.f2_sede = this.tab_cobros[idx].sed;
            var self = this;
            var data = { function: 'cargarFactura', id: this.f2_fac };
            function success(s) {
                var data = JSON.parse(s);
                self.f2_omitido = (data.est == 3) ? true : false;
                self.total_old = data.tot;
                data.det.forEach(f => {
                    self.f2_detalles_old.push({
                        id: f[0],
                        tip: f[7],
                        des: f[1],
                        can: f[2],
                        val: f[3],
                        act: f[4],
                        est: f[6],
                        tot: 0,
                        for: f[8]
                    });
                    self.f2_detalles_old_copy.push({
                        id: f[0],
                        tip: f[7],
                        des: f[1],
                        can: f[2],
                        val: f[3],
                        act: f[4],
                        est: f[6],
                        tot: 0,
                        for: f[8]
                    });
                });
                self.loading = false;
            }
            _callAjax(data, success);
        },
        guardarFactura(e = null) {
            (e != null) ? e.preventDefault() : null;

            var self = this;
            var changes = [];

            //detect new changes
            for (let i = 0; i < this.f2_detalles_old.length; i++) {
                if (
                    this.f2_detalles_old[i].des != this.f2_detalles_old_copy[i].des ||
                    this.f2_detalles_old[i].can != this.f2_detalles_old_copy[i].can ||
                    this.f2_detalles_old[i].val != this.f2_detalles_old_copy[i].val ||
                    this.f2_detalles_old[i].est != this.f2_detalles_old_copy[i].est ||
                    this.f2_detalles_old[i].tip != this.f2_detalles_old_copy[i].tip ||
                    this.f2_detalles_old[i].for != this.f2_detalles_old_copy[i].for ) {
                    changes.push(this.f2_detalles_old[i]);
                }
            }

            var data = {
                function: 'guardarFactura',
                fac: this.f2_fac,
                cob: null,
                omi: this.f2_omitido,
                tot: this.total_new,
                est: this.estado,
                old: changes,
                new: this.f2_detalles_new
            }
            function success(s) {
                if (s == "ok") {
                    self.cargarCobros();
                    self.cargarFactura(self.f2_fac, self.f2_idx)
                    alert("Cobro actualizado");
                } else {
                    self.cargarCobros();
                    alert("Se ha producido un error");
                }
            }
            _callAjax(data, success);
        },
        cargarResumen() {
            var self = this;
            var data = { function: 'cargarResumen', año: this.q1, mes: this.q2, tip: this.q3, cat: this.q4, sed: this.q5 };
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.resumen.total = f[0];
                    self.resumen.cobros = f[1];
                    self.resumen.pendientes = f[2];
                    self.resumen.pagados = f[3];
                    self.resumen.omitidos = f[4];
                    self.resumen.total_pag = f[5];
                    self.resumen.total_pen = f[6];
                });
            }
            _callAjax(data, success);
        },
        price(value) {
            let val = (value / 1).toFixed(0).replace('.', ',')
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
        },
        fecha(f) {
            return f.substring(0, 10)
        },
        eliminarFactura(id) {
            var conf = confirm('¿Está seguro que desea eliminar este cobro y toda su información?\nPasara a estado omitido');
            if (conf) {
                var self = this;
                var data = { function: 'eliminarDetalles', id: id };
                function success(s) {
                    if (s == "ok") {
                        self.cargarCobros();
                    }
                }
                _callAjax(data, success);
            }
        },
        cargarSedes() {
            var self = this;

            function success(s) {
                var data = JSON.parse(s);
                self.list_sedes = [];
                data.forEach(function (f) {
                    self.list_sedes.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('sedes_global', success);
        },
        cargarFormasPago() {
            var self = this;

            function success(s) {
                var data = JSON.parse(s);
                self.list_formas_pago = [];
                data.forEach(function (f) {
                    self.list_formas_pago.push({
                        id: f[0],
                        nom: f[1],
                    });
                });
            }
            _cargarLista('formas_pago', success);
        },
    },
    mounted() {
        this.start();
        this.cargarAñosCobros();
        this.cargarCategorias();
        this.cargarCobros();
        this.cargarResumen();
        this.cargarConceptos();
        this.cargarSedes();
        this.cargarFormasPago();
    },
});
