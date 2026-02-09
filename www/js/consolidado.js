var app = new Vue({
    el: "#app",
    data: {
        //Vars
        y: (new Date()).getFullYear(),
        m: (new Date()).getMonth(),
        q: '',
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
        //Forms
        mes: "",
        año: "",
        sed: "",
        //Tables
        list_sedes: [],
        tab_resultados: [],
        total_ingresos: 0,
        total_egresos: 0,
        saldo: 0
    },
    computed: {
        resumen() {
            var self = this;
            var tmp = this.tab_resultados;
            if (this.q != "") {
                tmp = tmp.filter(function (item) {
                    return (item.cuenta.toString().indexOf(self.q.toString()) > -1);
                });
            }

            return tmp;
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
        cargarInforme() {
            this.total_ingresos = 0;
            this.total_egresos = 0;
            this.saldo = 0;
            var self = this;
            var data = { function: 'cargarInformeConsolidado', mes: this.mes, anio: this.año, sed: this.sed };
            this.tab_resultados = [];
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.total_ingresos += (f[6] != '') ? parseFloat(f[6]) : 0;
                    self.total_egresos += (f[7] != '') ? parseFloat(f[7]) : 0;
                    self.tab_resultados.push({
                        fecha: f[0],
                        origen: f[1],
                        tipo: f[2],
                        recibo: f[3],
                        descripcion: f[4],
                        cuenta: f[5],
                        ingreso: f[6],
                        gasto: f[7],
                    });
                });
                self.saldo = self.total_ingresos - self.total_egresos;
            }
            _callAjax(data, success);
        },
        price(value) {
            let val = (value / 1).toFixed(0).replace('.', ',')
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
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
        submitSearch() {

        }
    },
    mounted() {
        this.start();
        this.cargarSedes();
        this.cargarInforme();
    }
});