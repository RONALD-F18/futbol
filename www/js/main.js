// JavaScript Document

var _root = ''; //pro
// var _root = 'futbolcloud/'; //dev
var _host = location.protocol + '//' + window.location.hostname + '/' + _root;
var _ajax = _host + "commutator.php";

$.ajaxSetup({
	url: _ajax,
	type: "POST"
});

//Global functions
function _callAjax(data, success) {
	$.ajax({ data: data, success: success });
}

function _callAjaxFile(funcion, datos) {
	var formData = new FormData();
	formData.append("function", funcion);

	var keys = Object.keys(datos);
	keys.forEach(function (k) {
		formData.append(k, datos[k]);
	});

	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("POST", _ajax, true);
	xmlhttp.send(formData);

	return xmlhttp;
}

function _cargarLista(lista, success) {
	$.ajax({ data: { function: 'cargarLista', list: lista }, success: success });
}

function _decodeList(list = '') {
	var tmp = [];
	var lista = list.split(",");
	lista.forEach(f => {
		tmp.push({
			key: f.split(':')[0],
			val: f.split(':')[1]
		});
	});
	return tmp;
}

function _encodeList(list = []) {
	var tmp = '';
	list.forEach(f, i => {
		tmp += f['key'] + ':' + f['val'];
		if ((i + 1) < list.length) {
			tmp += ','
		}
	});
	return tmp;
}

function _cerrarModal(id) {
	$(id).modal("hide");
}

function _showApp() {
	document.getElementById("app").style.visibility = "visible";
}

function _wordPlurar(cont, plu = "s") {
	return (cont != 1) ? plu : "";
}