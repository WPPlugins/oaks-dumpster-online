function o4ks_pop_up_dialog(o4ks_arg_config) {
	var o4ks_dialog_box = this;
	o4ks_dialog_box.config = o4ks_arg_config;

	this._o4ks_init = function() {
		if(o4ks_dialog_box.config.shield_div && o4ks_dialog_box.config.dialog_box_div) {
			o4ks_dialog_box.config.shield_div.onclick = function() { o4ks_dialog_box.o4ks_close_dialog(); }

			//create content of dialog box
			var o4ks_header_div = document.createElement("div");
			var o4ks_first_child = document.createElement("div");
			var o4ks_second_child = document.createElement("div");
			var o4ks_span = document.createElement("span");
			o4ks_span.innerHTML = "X";

			o4ks_second_child.appendChild(o4ks_span);

			o4ks_second_child.onclick = function() {
				o4ks_dialog_box.o4ks_close_dialog();
			}

			o4ks_header_div.appendChild(o4ks_first_child);
			o4ks_header_div.appendChild(o4ks_second_child);

			var o4ks_content_div = document.createElement("div");

			o4ks_dialog_box.config.dialog_box_div.appendChild(o4ks_header_div);
			o4ks_dialog_box.config.dialog_box_div.appendChild(o4ks_content_div);

			//keep track of some divs
			o4ks_dialog_box.header_div = o4ks_first_child;
			o4ks_dialog_box.content_div = o4ks_content_div;
		}
	}

	this.o4ks_open_dialog = function(o4ks_header, o4ks_content) {
		if(o4ks_dialog_box.header_div && o4ks_dialog_box.content_div) {
			//clear
			o4ks_dialog_box.header_div.innerHTML = "";
			o4ks_dialog_box.content_div.innerHTML = "";

			//fill
			o4ks_dialog_box.header_div.innerHTML = o4ks_header;
			o4ks_dialog_box.content_div.innerHTML = o4ks_content;

			//display
			o4ks_dialog_box.config.shield_div.style.display = "block";
			o4ks_dialog_box.config.dialog_box_div.style.display = "block";
		}
	}

	this.o4ks_close_dialog = function() {
		if(o4ks_dialog_box.header_div && o4ks_dialog_box.content_div) {
			//hide
			o4ks_dialog_box.config.dialog_box_div.style.display = "none";
			o4ks_dialog_box.config.shield_div.style.display = "none";

			//clear
			o4ks_dialog_box.header_div.innerHTML = "";
			o4ks_dialog_box.content_div.innerHTML = "";
		}
	}

	this._o4ks_init();
	return this;
}