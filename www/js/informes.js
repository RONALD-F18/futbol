var info = new Vue({
    el: "#app",
    data: {
        idi: idi,
        ent: '',
        cat: '',
        sem: '',
        fic: '',
        cic: '',
        per: '',
        fec: '',
        componentes: [],
        obs: '',
        materiales: '',
        obj: '',
        est: '',
        url: '',
        url2: '',
        sedes_global: [],
        global_sede: ''
    },
    methods: {
        cargarInforme() {
            var self = this;
            var data = { function: 'cargarInforme', id: this.idi };
            function success(s) {
                var d = JSON.parse(s);
                self.ent = d[0] + " " + d[1];
                self.cat = d[2];
                self.sem = d[3];
                self.fec = d[4];
                self.fic = d[5];
                self.cic = d[6];
                self.per = d[7];
                self.obs = d[8];
                self.materiales = d[9];
                self.obj = d[11];
                self.est = d[12];
                self.url = _host + d[13];
                self.url2 = _host + d[14];
            }
            _callAjax(data, success);
        },
        cargarComponentesInforme() {
            var self = this;
            var data = { function: 'cargarComponentesInforme', id: this.idi };
            function success(s) {
                var d = JSON.parse(s);
                self.componentes = [];
                d.forEach(f => {
                    self.componentes.push({
                        nom: f[0],
                        act: f[1],
                        tie: f[2],
                        por: f[3],
                        url: f[4]
                    });
                });
            }
            _callAjax(data, success);
        },
        cambiarEstadoInforme() {
            var data = { function: 'cambiarEstadoInforme', id: this.idi, est: this.est };
            function success(s) {
                if (s == 'ok') {
                    alert("Estado cambiado correctamente.");
                } else {
                    alert("Se ha presentado un error, no se ha podido cambiar el estado.");
                }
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
    },
    mounted() {
        this.cargarSedesGlobal();
        this.cargarInforme();
        this.cargarComponentesInforme();
    },
});
