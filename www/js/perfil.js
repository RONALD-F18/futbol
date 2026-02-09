// JavaScript Document
var app = new Vue({
    el: '#app',
    data: {
        //Formularios
        f1_id: "",
        f1_rol: "",
        f1_nom: "",
        f1_ape: "",
        f1_ema: "",
        f1_pw1: "",
        f1_pw2: ""
    },
    methods: {
        actualizarUsuario(e){
            e.preventDefault();
            var self = this;
            var data = { 
                function: 'actualizarUsuario',
                id: this.f1_id,
                nom: this.f1_nom,
                ape: this.f1_ape,
                ema: this.f1_ema,
                pw1: this.f1_pw1,
                pw2: this.f1_pw2
            };
            function success(s){
                if(s=="ok"){
                    alert("Usuario actualizado exitosamente \nPara ver reflejados los cambios en todo el sistema vuelva a iniciar sesión.");
                    self.cargarUsuario();   
                    location.reload();
                }else{
                    alert("Hubo un error al actualizar \nEs posible que su contraseña sea incorrecta o no haya modificado ningún dato. Revise e intente nuevamente.");   
                    self.f1_pw2 = "";
                    location.reload();
                }
            }
            _callAjax(data, success);
        },
        cargarUsuario(){
            var self = this;
            var data = {function: 'cargarUsuario'};
            function success(s){
                var data = JSON.parse(s);
                data.forEach(f => {
                    self.f1_id = f[0];
                    self.f1_rol = f[1];
                    self.f1_nom = f[2];
                    self.f1_ape = f[3];
                    self.f1_ema = f[4];
                    self.f1_pw1 = "";
                    self.f1_pw2 = "";
                });
               
            }
            _callAjax(data, success);
        }
    },
    mounted() {
       this.cargarUsuario();
    },
  });
  