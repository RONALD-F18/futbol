var app = new Vue({
    el: "#app",
    data: {
        //Vars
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
        //Forms
        mes: "",
        año: "",
        sed: "",
        //Tables
        list_sedes: [],
        tab_resultados: []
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
            var self = this;
            var data = { function: 'cargarInformeEgresos', mes: this.mes, anio: this.año, sed: this.sed };
            this.tab_resultados = [];
            function success(s) {
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.tab_resultados.push({
                        nombre: f[0],
                        valor: f[1]      
                    });
                });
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
    },
    mounted() {
        this.start();
        this.cargarSedes();
        this.cargarInforme();
    }
});