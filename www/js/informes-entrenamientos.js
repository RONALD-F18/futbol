// JavaScript Document
var app = new Vue({
  el: '#app',
  data: {
    y: (new Date()).getFullYear(),
    ent: "",
    tab_informes: [],
    list_entrenadores: [],
    list_años: [],
    anio: (new Date()).getFullYear(),
    sedes_global: [],
    global_sede: (rol!=2&&rol!=4)?'':-1,
  },
  computed: {
    informes() {
      var self = this;
      return this.tab_informes.filter(function (item) {
          return item.fec.substring(0,4) == self.anio.toString();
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
    cargarListaEntrenadores() {
      var self = this;
      var data = { function: 'cargarListaCompletaEntrenadores' };
      function success(s) {
        var data = JSON.parse(s);
        self.list_entrenadores = [];
        data.forEach(function (f) {
          self.list_entrenadores.push({
            id: f[0],
            nom: f[1],
            ape: f[2],
            car: f[3]
          });
        });
      }
      _callAjax(data, success);
    },
    cargarInformes() {
      localStorage.ent = this.ent;
      var self = this;
      var data = { function: 'cargarInformesEntrenamientos', id: this.ent, sed: this.global_sede };
      function success(s) {
        var data = JSON.parse(s);
        console.log(data);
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
            est: (f[8]==0) ? 'Pendiente de revisión' : 'Aprobado'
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
  },
  mounted() {
    this.start();
    
    if (localStorage.ent) {
      this.ent = localStorage.ent;
    }

    setTimeout(() => {
      this.cargarInformes();
    }, 250);
    this.cargarSedesGlobal();
    this.cargarListaEntrenadores();
  },
});

