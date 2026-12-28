function o4ks_cls_address_vldtr(o4ks_arg_config) { 
     var o4ks_address_data = this;
     o4ks_address_data.config = o4ks_arg_config;
     o4ks_address_data.random_number = Math.floor(Math.random() * 1000000);

     this._o4ks_init = async function() {
          let o4ks_waitForGoogle = async function() {
               return new Promise(function(o4ks_resolve) {
                    async function o4ks_isItReady() {
                         if(typeof(google.maps.places) !== "undefined") {
                              try { //make a call to make sure the api is included in the key.
                                    //this call is not included in billing because the get details never
                                    //never gets called.
                                   const o4ks_token = new google.maps.places.AutocompleteSessionToken();
                                   const o4ks_suggestions = await google.maps.places.AutocompleteSuggestion.fetchAutocompleteSuggestions({
                                        sessionToken: o4ks_token,
                                        input: "588",
                                        language: "en-US",
                                        includedRegionCodes: ["us", "ca"]    
                                   });
                              } catch(e) {
                                    o4ks_resolve(1);
                              } 
                              o4ks_resolve(0);
                         } else {
                              setTimeout(o4ks_isItReady, 50);
                         }
                    } 
                    o4ks_isItReady();
               });
          };

          let o4ks_legacy_check = await o4ks_waitForGoogle();

          if(o4ks_legacy_check) {
               o4ks_address_data._o4ks_init_legacy(); 
               return; 
          }

          let o4ks_address_suggestion_wrap                   = document.createElement("div");
          o4ks_address_suggestion_wrap.style.position        = "absolute";
          o4ks_address_suggestion_wrap.style.marginTop       = "1px";
          o4ks_address_suggestion_wrap.style.borderRadius    = "1px";
          o4ks_address_suggestion_wrap.style.backgroundColor = "#ffffff";
          o4ks_address_suggestion_wrap.style.zIndex          = 1;

          //allow developers to style it
          o4ks_address_suggestion_wrap.setAttribute("class", "o4ks_address_suggestion_wrap");

          o4ks_address_data.address_suggestion_wrap          = o4ks_address_suggestion_wrap;
          o4ks_address_data.config.searchCtrl.after(o4ks_address_suggestion_wrap);
     
          //setup event listensers on fields
          o4ks_address_data.config.searchCtrl.addEventListener("keyup", function(o4ks_e) {
               if(o4ks_e.key != "ArrowDown" && o4ks_e.key != "ArrowUp" && o4ks_e.key != "ArrowLeft" && o4ks_e.key != "ArrowRight" && o4ks_e.key) {       
                    clearTimeout(o4ks_address_data.searchTimeOut);  
                    o4ks_address_data.searchTimeOut = setTimeout(function() {
                         if(!String(o4ks_address_data.config.searchCtrl.value).trim()) { 
                              o4ks_address_data.address_suggestion_wrap.innerHTML = "";
                              o4ks_address_data.address_suggestion_wrap.style.boxShadow = "none";
                              return; 
                         }

                         //if we are using the search bar to act as the address bar aswell. then trigger the address changed
                         if(o4ks_address_data.config.addressCtrl && (o4ks_address_data.config.addressCtrl == o4ks_address_data.config.searchCtrl)) {
                              o4ks_address_data._o4ks_address_changed();
                         }
      
                         o4ks_address_data._o4ks_get_suggestions(o4ks_address_data.config.searchCtrl.value);
                         o4ks_address_data.address_suggestion_wrap.style.boxShadow = "0px 0px 4px 1px #d2d2d2";
                    }, 500);
               }
          });

          o4ks_address_data.config.searchCtrl.addEventListener("keydown", function(o4ks_e) {
               let o4ks_address_suggestions_wrap = document.getElementById("o4ks_"+o4ks_address_data.random_number+"_AddrVldtrSuggestionsContent");
               if(!o4ks_address_suggestions_wrap) { return; }

               let o4ks_selected = function(o4ks_argDiv) {
                    o4ks_argDiv.parentElement.style.color = "#0174ab";
                    o4ks_argDiv.parentElement.style.backgroundColor = "#dddddd";
                    o4ks_address_data.config.searchCtrl.value = o4ks_argDiv.valHTML;
               };

               let o4ks_unSelected = function(o4ks_argDiv) {
                    o4ks_argDiv.parentElement.style.removeProperty("color");
                    o4ks_argDiv.parentElement.style.removeProperty("background-color");
               };
 
               if(o4ks_e.key == "ArrowDown" || o4ks_e.key == "ArrowUp" || o4ks_e.key == "Enter") {
                    let o4ks_child_wrappers = Array.from(o4ks_address_suggestions_wrap.children);

                    if(o4ks_e.key == "ArrowDown" || o4ks_e.key == "ArrowUp") {
                         clearTimeout(o4ks_address_data.cursorTimeout);
                         o4ks_child_wrappers.forEach(function(o4ks_argDiv) {
                              o4ks_unSelected(o4ks_argDiv.children[0]);
                         });

                         if(String(o4ks_address_suggestions_wrap.keyIndex) == "") {
                              o4ks_address_suggestions_wrap.keyIndex  = -1;
                         }

                         if(o4ks_e.key == "ArrowDown") {
                              if(o4ks_address_suggestions_wrap.keyIndex < o4ks_child_wrappers.length) {
                                   o4ks_address_suggestions_wrap.keyIndex++;
                              }

                              if(o4ks_address_suggestions_wrap.keyIndex == o4ks_child_wrappers.length) {
                                   o4ks_address_suggestions_wrap.keyIndex = -1;
                              }
                         } else {
                              if(o4ks_address_suggestions_wrap.keyIndex >= -1) {
                                   o4ks_address_suggestions_wrap.keyIndex--;
                              }

                              if(o4ks_address_suggestions_wrap.keyIndex == -2) {
                                   o4ks_address_suggestions_wrap.keyIndex = o4ks_child_wrappers.length - 1;
                              }
                         }

                         if(o4ks_child_wrappers[o4ks_address_suggestions_wrap.keyIndex]) {
                              let o4ks_nextDiv = o4ks_child_wrappers[o4ks_address_suggestions_wrap.keyIndex].children[0];
                              o4ks_selected(o4ks_nextDiv);
                         } else {
                              o4ks_address_data.config.searchCtrl.value = o4ks_address_suggestions_wrap.keyOrgVal;
                         }

                         //for smooth transition
                         o4ks_address_data.config.searchCtrl.style.caretColor = 'transparent';
                         o4ks_address_data.cursorTimeout = setTimeout(function() {
                              let o4ks_valLength = o4ks_address_data.config.searchCtrl.value.length;
                              o4ks_address_data.config.searchCtrl.setSelectionRange(o4ks_valLength, o4ks_valLength);
                              o4ks_address_data.config.searchCtrl.style.removeProperty("caret-color");
                         }, 10);
                    } else if(o4ks_e.key == "Enter") {
                         if(o4ks_child_wrappers[o4ks_address_suggestions_wrap.keyIndex]) {
                              let o4ks_nextDiv = o4ks_child_wrappers[o4ks_address_suggestions_wrap.keyIndex].children[0];
                              o4ks_nextDiv.click();
                              o4ks_address_data.config.searchCtrl.blur();
                         }
                    }
               }
          });

          o4ks_address_data.config.searchCtrl.addEventListener("focus", function(o4ks_e) {      
               clearTimeout(o4ks_address_data.searchTimeOut);  
               o4ks_address_data.searchTimeOut = setTimeout(function() {
                    if(!String(o4ks_address_data.config.searchCtrl.value).trim()) { return; }
                    o4ks_address_data._o4ks_get_suggestions(o4ks_address_data.config.searchCtrl.value);
                    o4ks_address_data.address_suggestion_wrap.style.boxShadow = "0px 0px 4px 1px #d2d2d2";
               }, 500);
          });

          o4ks_address_data.config.searchCtrl.addEventListener("blur", function(o4ks_e) { 
               clearTimeout(o4ks_address_data.blurTimeOut);  
               o4ks_address_data.blurTimeOut = setTimeout(function() {
                    let o4ks_address_suggestions_wrap_content = document.getElementById("o4ks_"+o4ks_address_data.random_number+"_AddrVldtrSuggestionsContent");
                    if(o4ks_address_suggestions_wrap_content) {
                         o4ks_address_data.config.searchCtrl.value = o4ks_address_suggestions_wrap_content.keyOrgVal;
                    }

                    o4ks_address_data.address_suggestion_wrap.innerHTML = "";
                    o4ks_address_data.address_suggestion_wrap.style.boxShadow = "none";
               }, 500);
          });

          //if we are not using the search bar to act as the address bar, then set an onchange handler. Otherwise skip it
          if(o4ks_address_data.config.addressCtrl && (o4ks_address_data.config.addressCtrl != o4ks_address_data.config.searchCtrl)) {
               o4ks_address_data.config.addressCtrl = o4ks_address_data._o4ks_address_changed;
          }

          o4ks_address_data.config.cityCtrl.onchange   = o4ks_address_data._o4ks_address_changed;
          o4ks_address_data.config.stateCtrl.onchange  = o4ks_address_data._o4ks_address_changed;
          o4ks_address_data.config.postalCtrl.onchange = o4ks_address_data._o4ks_address_changed; 
     };

     this._o4ks_init_legacy = function() {
          let o4ks_search = o4ks_address_data.config.searchCtrl;
          let o4ks_place_auto_complete = new google.maps.places.Autocomplete(
               o4ks_search, { 
                    fields: ['geometry', 'address_component', 'type']
               }
          );

          let o4ks_call_back = function () {
               o4ks_address_data._o4ks_fill_in_address_legacy();
          }

          o4ks_place_auto_complete.addListener('place_changed',  o4ks_call_back);
          o4ks_address_data.placeautocomplete_legacy = o4ks_place_auto_complete;

          //limit the counties to usa and canada
          o4ks_place_auto_complete.setComponentRestrictions({
               country: ['us', 'ca']
          });

          //setup event listensers on fields
          o4ks_address_data.config.addressCtrl.onchange = function() { o4ks_address_data._o4ks_address_changed(1); }
          o4ks_address_data.config.cityCtrl.onchange    = function() { o4ks_address_data._o4ks_address_changed(1); }
          o4ks_address_data.config.stateCtrl.onchange   = function() { o4ks_address_data._o4ks_address_changed(1); }
          o4ks_address_data.config.postalCtrl.onchange  = function() { o4ks_address_data._o4ks_address_changed(1); }
     }

     this._o4ks_get_suggestions = async function(o4ks_v) { 
          //creating a new session if it does not exist.
          const o4ks_token = o4ks_address_data.token_session ? o4ks_address_data.token_session : new google.maps.places.AutocompleteSessionToken();
          o4ks_address_data.token_session = o4ks_token;

          let o4ks_options = {
               sessionToken: o4ks_token,
               input: o4ks_v,
               language: "en-US",
               includedRegionCodes: ["us", "ca"]
          };

          const o4ks_suggestions = await google.maps.places.AutocompleteSuggestion.fetchAutocompleteSuggestions(o4ks_options);
          const o4ks_suggestions_array = o4ks_suggestions.suggestions;

          let o4ks_fill_structure = function(o4ks_address_suggestions_wrap) {
               o4ks_address_suggestions_wrap.innerHTML = "";
               o4ks_address_suggestions_wrap.keyIndex  = "";
               o4ks_address_suggestions_wrap.keyOrgVal = o4ks_address_data.config.searchCtrl.value;

               o4ks_suggestions_array.forEach(function(o4ks_suggestion, o4ks_index) {
                    const o4ks_place_prediction = o4ks_suggestion.placePrediction;
                    let o4ks_input_wrap              = document.createElement("div");
                    let o4ks_input                   = document.createElement("div");
                    o4ks_input.style.whiteSpace      = "nowrap";
                    o4ks_input.style.borderRadius    = "0px";
                    o4ks_input.style.border          = "0px";
                    o4ks_input.style.padding         = "10px";
                    o4ks_input.style.cursor          = "pointer";

                    let o4ks_icon                    = document.createElement("i");
                    o4ks_icon.style.verticalAlign    = "middle";
                    o4ks_icon.style.fontSize         = "14pt";
                    o4ks_icon.style.marginRight      = "5px";
                    o4ks_icon.style.color            = "#808080";

                    o4ks_icon.setAttribute("class", "material-icons");
                    o4ks_icon.innerHTML = "place";

                    o4ks_input.appendChild(o4ks_icon);
                    o4ks_input.appendChild(document.createTextNode(o4ks_place_prediction.text.toString()));
                    o4ks_input.valHTML = o4ks_place_prediction.text.toString();

                    if(o4ks_index < o4ks_suggestions_array.length - 1) {
                         o4ks_input_wrap.style.borderBottom = "1px solid #d1cfcf";
                    }

                    o4ks_input.onmouseover = function() {
                         this.style.color = "#0174ab";
                         this.style.backgroundColor = "#f5f5f5";
                    };
                    o4ks_input.onmouseout = function() {
                         this.style.removeProperty("color");
                         this.style.removeProperty("background-color");
                    }
                    o4ks_input.onclick = function() {
                         clearTimeout(o4ks_address_data.blurTimeOut);
                         clearTimeout(o4ks_address_data.searchTimeOut);
                         o4ks_address_data._o4ks_fill_in_address(o4ks_place_prediction);
                         o4ks_address_data.address_suggestion_wrap.innerHTML = "";
                         o4ks_address_data.address_suggestion_wrap.style.boxShadow = "none";
                    }

                    o4ks_input_wrap.appendChild(o4ks_input);
                    o4ks_address_suggestions_wrap.appendChild(o4ks_input_wrap);
               });
          };

          let o4ks_build_structure = function() {
               let o4ks_flex_master_div                 = document.createElement("div");
               o4ks_flex_master_div.style.flexDirection = "column";
               o4ks_flex_master_div.style.display       = "flex";

               //content
               let o4ks_address_suggestions_wrap                = document.createElement("div");
               o4ks_address_suggestions_wrap.setAttribute("id", "o4ks_"+o4ks_address_data.random_number+"_AddrVldtrSuggestionsContent");
               o4ks_address_suggestions_wrap.style.border       = "1px solid #d1cfcf";
               o4ks_address_suggestions_wrap.style.borderBottom = "0px";
               o4ks_address_suggestions_wrap.style.overflowY    = "auto";
               o4ks_address_suggestions_wrap.style.maxHeight    = "300px";

               o4ks_fill_structure(o4ks_address_suggestions_wrap);

               o4ks_flex_master_div.appendChild(o4ks_address_suggestions_wrap);

               //logo
               let o4ks_powered_by_wrap = document.createElement("div");
               o4ks_powered_by_wrap.style.border    = "1px solid #d1cfcf";          
               o4ks_powered_by_wrap.style.borderTop = "0px";

               let o4ks_powered_by = document.createElement("div");
               o4ks_powered_by.style.borderRadius  = "0px";
               o4ks_powered_by.style.border        = "0px";
               o4ks_powered_by.style.padding       = "10px";

               o4ks_powered_by.style.color         = "#808080";
               o4ks_powered_by.style.textAlign     = "right";
               o4ks_powered_by.style.fontWeight    = "bold";
               o4ks_powered_by.style.pointerEvents = "none";
               o4ks_powered_by.innerHTML           = "powered by";

               let o4ks_icon = document.createElement("img");
               o4ks_icon.setAttribute("src", o4ks_address_data.config.imageUrl+"/Google_logo.png");

               o4ks_icon.style.height        = "18px";
               o4ks_icon.style.verticalAlign = "middle";
               o4ks_icon.style.marginLeft    = "5px";

               o4ks_powered_by.appendChild(o4ks_icon);
               o4ks_powered_by_wrap.appendChild(o4ks_powered_by);

               o4ks_flex_master_div.appendChild(o4ks_powered_by_wrap);

               //put it together
               o4ks_address_data.address_suggestion_wrap.appendChild(o4ks_flex_master_div);
          };

          let o4ks_address_suggestions_wrap = document.getElementById("o4ks_"+o4ks_address_data.random_number+"_AddrVldtrSuggestionsContent");

          if(!o4ks_address_suggestions_wrap) {
               o4ks_build_structure();
          } else { 
               o4ks_fill_structure(o4ks_address_suggestions_wrap);
          }
     };

     this._o4ks_fill_in_address = async function (o4ks_place_prediction) {
          var o4ks_place = o4ks_place_prediction.toPlace();

          await o4ks_place.fetchFields({fields: ['location', 'addressComponents', 'types', 'displayName']});

          //clear session token, this way we create a
          //new one when the suggestion triggers again
          o4ks_address_data.token_session = undefined;

          if (!o4ks_place.location) {
               o4ks_address_data.o4ks_refresh_google_verification();

               if(o4ks_address_data.dBox) {
                    o4ks_address_data.dBox.o4ks_open_dialog("WARNING!!", 'No details available for input: '+o4ks_place.displayName);
               }
               return;
          }
        
          //get autocompleted address
          let o4ks_street_number = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'street_number' );
          o4ks_street_number.shortText = o4ks_street_number.shortText ? o4ks_street_number.shortText : o4ks_address_data.config.searchCtrl.value.split(' ')[0].replaceAll(/\D/g, '');
  
          let o4ks_street_name = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'street_address' );
          o4ks_street_name = o4ks_street_name.longText ? o4ks_street_name : o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'route' );
          o4ks_street_name = o4ks_street_name.longText ? o4ks_street_name : o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'intersection' );
  
          let o4ks_city = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'locality' );
          o4ks_city = o4ks_city.longText ? o4ks_city : o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'administrative_area_level_3' );
          o4ks_city = o4ks_city.longText ? o4ks_city : o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'sublocality_level_1' );
  
          let o4ks_state = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'administrative_area_level_1' );
          let o4ks_postal = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'postal_code' );         
          let o4ks_postal_suffix = o4ks_address_data._o4ks_find_address_component( o4ks_place.addressComponents, 'postal_code_suffix' );

          //we are done, clear address field
          o4ks_address_data.config.addressCtrl.value = "";

          //however, is state part of the selected country ?
          //if not we dont want to go any further than this
          var found_state = 0;
          for(var option of o4ks_address_data.config.stateCtrl.options) {
               if(option.value == o4ks_state.shortText) {
                    found_state++;
               }
          }

          if(!found_state) {
               o4ks_address_data.o4ks_refresh_google_verification();

               if(o4ks_address_data.dBox) {
                    o4ks_address_data.dBox.o4ks_open_dialog("WARNING!!", "This address appears to reside in a country that is not accepted by this company");
               }
               return;
          }

          o4ks_address_data.config.addressCtrl.value = `${o4ks_street_number.shortText} ${o4ks_street_name.shortText}`;
          o4ks_address_data.config.cityCtrl.value = o4ks_city.longText;
          o4ks_address_data.config.stateCtrl.value = o4ks_state.shortText;
          o4ks_address_data.config.postalCtrl.value = o4ks_postal.shortText;

          //check if the address is rooftop
          let o4ks_verified = 0;
          if(o4ks_place.types.includes('premise') || o4ks_place.location.location_type == 'ROOFTOP' || o4ks_postal_suffix.shortText.length) {
               //TODO::
               o4ks_verified = 1;
          } else if(document.getElementById("o4ks_google_status_bypass").value == "On") {
               //we are going to check for valid cordinates
               let o4ks_coordinate_validate = function() {
                    let o4ks_pattern = new RegExp("^-?[1-9]\\d{1,2}($|\.\\d+$)");

                    if(!o4ks_place.location) { return 0; }

                    let o4ks_lat = o4ks_place.location.lat() * 1;
                    let o4ks_lng = o4ks_place.location.lng() * 1;

                    if(!o4ks_pattern.exec(o4ks_lat)) { return 0; }
                    if(!o4ks_pattern.exec(o4ks_lng)) { return 0; }

                    if(!(o4ks_lat <= 90 && o4ks_lat >= -90)) { return 0; }
                    if(!(o4ks_lng <= 180 && o4ks_lng >= -180)) { return 0; }
                    return 2;
               }

               o4ks_verified = o4ks_coordinate_validate();
          }

          o4ks_address_data.o4ks_refresh_google_verification(o4ks_verified);
     };

     this._o4ks_fill_in_address_legacy = function() {
          var o4ks_place = o4ks_address_data.placeautocomplete_legacy.getPlace();

          if (!o4ks_place.geometry) {
               o4ks_address_data.o4ks_refresh_google_verification();

               if(o4ks_address_data.dBox) {
                    o4ks_address_data.dBox.o4ks_open_dialog("WARNING!!", 'No details available for input: '+o4ks_place.name);
               }
               return;
          }
        
          //get autocompleted address
          let o4ks_street_number = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'street_number', 1);
          o4ks_street_number.short_name = o4ks_street_number.short_name ? o4ks_street_number.short_name : o4ks_address_data.config.searchCtrl.value.split(' ')[0].replaceAll(/\D/g, '');
  
          let o4ks_street_name = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'street_address' );
          o4ks_street_name = o4ks_street_name.long_name ? o4ks_street_name : o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'route', 1);
          o4ks_street_name = o4ks_street_name.long_name ? o4ks_street_name : o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'intersection', 1);
  
          let o4ks_city = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'locality', 1);
          o4ks_city = o4ks_city.long_name ? o4ks_city : o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'administrative_area_level_3', 1);
          o4ks_city = o4ks_city.long_name ? o4ks_city : o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'sublocality_level_1', 1);
  
          let o4ks_state = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'administrative_area_level_1', 1);
          let o4ks_postal = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'postal_code', 1);         
          let o4ks_postal_suffix = o4ks_address_data._o4ks_find_address_component(o4ks_place.address_components, 'postal_code_suffix', 1);

          //we are done, clear address field
          o4ks_address_data.config.addressCtrl.value = "";

          //however, is state part of the selected country ?
          //if not we dont want to go any further than this
          var found_state = 0;
          for(var option of o4ks_address_data.config.stateCtrl.options) {
               if(option.value == o4ks_state.short_name) {
                    found_state++;
               }
          }

          if(!found_state) {
               o4ks_address_data.o4ks_refresh_google_verification();
               if(o4ks_address_data.dBox) {
                    o4ks_address_data.dBox.o4ks_open_dialog("WARNING!!", "This address appears to reside in a country that is not accepted by this company");
               }
               return;
          }

          o4ks_address_data.config.addressCtrl.value = `${o4ks_street_number.short_name} ${o4ks_street_name.short_name}`;
          o4ks_address_data.config.cityCtrl.value    = o4ks_city.long_name;
          o4ks_address_data.config.stateCtrl.value   = o4ks_state.short_name;
          o4ks_address_data.config.postalCtrl.value  = o4ks_postal.short_name;

          //check if the address is rooftop
          let o4ks_verified = 0;
          if(o4ks_place.types.includes('premise') || o4ks_place.geometry.location_type == 'ROOFTOP' || o4ks_postal_suffix.short_name.length) {
               //TODO::
               o4ks_verified = 1;
          } else if(document.getElementById("o4ks_google_status_bypass").value == "On") {
               //we are going to check for valid cordinates
               let o4ks_coordinate_validate = function() {
                    let o4ks_pattern = new RegExp("^-?[1-9]\\d{1,2}($|\.\\d+$)");

                    if(!o4ks_place.geometry) { return 0; }
                    if(!o4ks_place.geometry.location) { return 0; }

                    let o4ks_lat = o4ks_place.geometry.location.lat() * 1;
                    let o4ks_lng = o4ks_place.geometry.location.lng() * 1;

                    if(!o4ks_pattern.exec(o4ks_lat)) { return 0; }
                    if(!o4ks_pattern.exec(o4ks_lng)) { return 0; }

                    if(!(o4ks_lat <= 90 && o4ks_lat >= -90)) { return 0; }
                    if(!(o4ks_lng <= 180 && o4ks_lng >= -180)) { return 0; }
                    return 2;
               }

               o4ks_verified = o4ks_coordinate_validate();
          }

          o4ks_address_data.o4ks_refresh_google_verification(o4ks_verified);
     }

     this._o4ks_find_address_component = function(o4ks_address_array, o4ks_search, o4ks_arg_legacy) {
          for( let i = 0; i < o4ks_address_array.length; i++ ) {
               if ( o4ks_address_array[i].types[0] == o4ks_search ) {
                    return o4ks_address_array[i];
               }
          }
          if(o4ks_arg_legacy) {
               return { long_name: '', short_name: '', types: [ o4ks_search ] };
          }
          return { longText: '', shortText: '', types: [ o4ks_search ] };
     };

     this.o4ks_refresh_google_verification = function(o4ks_arg_code) {
          switch( o4ks_arg_code ) {
               case 1:
                    o4ks_address_data.config.validateCtrl.innerHTML = 'VERIFIED';
                    o4ks_address_data.config.validateCtrl.className = 'o4ks_verify_success';
                    break;
               case 2:
                    o4ks_address_data.config.validateCtrl.innerHTML = 'BYPASSED';
                    o4ks_address_data.config.validateCtrl.className = 'o4ks_verify_success';
                    break;
               default:
                    o4ks_address_data.config.validateCtrl.innerHTML = 'NOT VERIFIED';
                    o4ks_address_data.config.validateCtrl.className = 'o4ks_verify_error';
                    break;
          }
     };

     this._o4ks_address_changed = function(o4ks_arg_legacy) {
          let o4ks_the_work = function() {
               if(o4ks_address_data.config.validateCtrl.className != 'o4ks_verify_error') {
                    o4ks_address_data.o4ks_refresh_google_verification();
               }
               //reset error div if its present
               if(document.getElementsByClassName("o4ks-error-msg") && document.getElementsByClassName("o4ks-error-msg")[0]) {
                    document.getElementsByClassName("o4ks-error-msg")[0].remove();
               }
          };

          if(o4ks_arg_legacy) {
               o4ks_the_work();
               return;
          }

          clearTimeout(o4ks_address_data.changeTimeout);
          o4ks_address_data.changeTimeout = setTimeout(function() {
               o4ks_the_work();  
          }, 500);
     };

     this._o4ks_set_defaults = function() {
          if ( !o4ks_address_data.config.addressCtrl   ) o4ks_address_data.config.addressCtrl   = o4ks_address_data._o4ks_create_input_text_obj();
          if ( !o4ks_address_data.config.cityCtrl      ) o4ks_address_data.config.cityCtrl      = o4ks_address_data._o4ks_create_input_text_obj();
          if ( !o4ks_address_data.config.stateCtrl     ) o4ks_address_data.config.stateCtrl     = o4ks_address_data._o4ks_create_input_text_obj();
          if ( !o4ks_address_data.config.postalCtrl    ) o4ks_address_data.config.postalCtrl    = o4ks_address_data._o4ks_create_input_text_obj();

          if(o4ks_address_data.config.errorShield && o4ks_address_data.config.errorDialog) {
               var config = new Object();
               config.shield_div = o4ks_address_data.config.errorShield;
               config.dialog_box_div = o4ks_address_data.config.errorDialog;
               if((typeof(o4ks_pop_up_dialog) == "function")) {
                    o4ks_address_data.dBox = new o4ks_pop_up_dialog(config);
               }
          }
     };

     this._o4ks_create_input_text_obj = function() {
        let o4ks_input = document.createElement('INPUT');
        o4ks_input.setAttribute('type', 'text');
        return o4ks_input;
     };

     this._o4ks_set_defaults();
     this._o4ks_init();
     return this;
}



