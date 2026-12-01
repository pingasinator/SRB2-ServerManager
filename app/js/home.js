
const server_name_element = document.getElementById('config-server-name');
const server_port_element = document.getElementById('config-server-port');
const server_maxplayers_element = document.getElementById('config-server-maxplayers');
const server_map_element = document.getElementById('config-server-map');
const server_gametype_element = document.getElementById('config-server-gametype');
const server_character_element = document.getElementById("config-server-forcecharacter");
const server_motd_element = document.getElementById("config-server-motd");
const server_room_element = document.getElementById("config-server-room")
const server_masterserver_element = document.getElementById("config-server-masterserver");
const server_password_element = document.getElementById("config-server-password");
const server_timelimit_element = document.getElementById("config-server-timelimit");
const server_pointlimit_element = document.getElementById("config-server-pointlimit")
const server_allowdownload_element = document.getElementById("config-server-allowdownload");
const server_downloadsize_element = document.getElementById("config-server-downloadsize");

const servers_table_element = document.getElementById('server-table');

const server_filter_element = document.getElementById("server-filter");
const addon_filter_element = document.getElementById("addon-filter");

async function action(actionName){

    let list  = get_selected_servers();

    if(list.length > 0){
        list.map(async (server) =>{

            let req = await fetch(host_url + "/index.php",{
                method:"POST",
                body: new URLSearchParams({manage:"API",action: actionName + '_server',Name:server})
            });

            let res = req.json();

            res.then(async (data) => {
                send_notification(`<span>${data.output} <br> Code : ${data.code}</span>`,data.code === 0 ? "valide" : "error");
                await init_list_servers();
            })
        })
    }
}

async function create_server() {

    let req = await fetch(host_url + "/index.php",{
        method:"POST",
        body: new URLSearchParams({
            manage:"API",
            action:'create_server',
            Name:server_name_element.value,
            Port:server_port_element.value,
            MaxPlayers:server_maxplayers_element.value,
            GameType:server_gametype_element.value,
            Map:server_map_element.value,
            MOTD:server_motd_element.value,
            Room:server_room_element.value,
            AllowDownload:server_allowdownload_element.value,
            DownloadSize:server_downloadsize_element.value,
            ForceCharacter:server_character_element.value,
            MasterServer:server_masterserver_element.value,
            Password:server_password_element.value,
            TimeLimit:server_timelimit_element.value,
            PointLimit:server_pointlimit_element.value,
            Commands:JSON.stringify(commands)
        })
    });

    let res = req.json();

    res.then(async (data) => {
        send_notification(`<span>${data.output} <br> code : ${data.code}</span>`,"valide");
        await init_list_servers();
    })
}

async function delete_addon(addonName){

    let content = "";

    let req = await fetch(host_url + "/index.php",{
        method:"POST",
        body: new URLSearchParams({manage:"API", action:"delete_addon", Name:addonName})
    });

    if(req.ok){

        let res = req.json();

        res.then(async (data) => {
            if(data.list_servers){
                content = `<span>you can't delete this addon ! <br>
                             you need to remove it from the servers : </span>
                            <ul>`;

                data.list_servers.map((server) => {
                    content += `<li>${server}</li>`;
                })

                content += "</ul>";

                send_notification(content,"error");
            }else{
                send_notification(`<span>${data.output} <br> Code : ${data.code}</span>`,"valide");
            }

            await init_list_addons();
        })

    }else{
        console.error("Error : " + req.status);
    }

}

async function resume_addon(addonName){
    open_container('card_check_addon_background');

    const form_update_addonName = document.getElementById('form-update-addonName');

    const check_addon_title_element = document.getElementById('check-addon-title')
    const check_addon_preview_image_element = document.getElementById('card-checkaddon-previewimage')
    const check_addon_description_element = document.getElementById('check-addon-description');
    const check_addon_size_element = document.getElementById('check-addon-size');

    const check_addon_maps_table_tbody_element = document.getElementById('check-addon-maps-table').children[1];
    const check_addon_characters_table_tbody_element = document.getElementById('check-addon-characters-table').children[1];
    form_update_addonName.value = addonName;

    let req = await fetch(host_url + "/index.php",{
        method:"POSt",
        body: new URLSearchParams({manage:"API",action:"get_addon",Name:addonName})
    })

    if(req.ok){
        let res = req.json();

        res.then((data) => {

            check_addon_title_element.innerText = data.name;
            check_addon_preview_image_element.src = host_url + "/app/addons/icons/" +data.icon;
            check_addon_size_element.innerHTML = "Size : " + data.size + " MB";
            check_addon_description_element.innerText = data.description;

            let map_content = "";
            let character_content = "";

            data.maps.map((map) => {
                map_content += `<tr><td>${map.levelname}</td><td>${map.id}</td></tr>`
            })

            data.characters.map((character) => {
                character_content += `<td>${character.skinName}</td>`
            })

            check_addon_maps_table_tbody_element.innerHTML = map_content;
            check_addon_characters_table_tbody_element.innerHTML = character_content;
        })
    }else{
        console.error("Error : " + req.status);
    }
}

async function init_list_servers(){

    check_all_element.checked = false;
    let content = "";
    servers_table_element.children[1].innerHTML = `<div>Loading <img id="loading_img" src="app/img/sonic-running.gif" alt="sonic_running"></div>`

    let req = await fetch(host_url + "/index.php", {
        method:"POST",
        body: new URLSearchParams({manage:"API",action:'list_servers'})
    })

    if(req.ok){
        let res = req.json();

        res.then((data) => {

            data.map((server) => {
                console.log(server)
                content += server.server.Name.toLowerCase().includes(server_filter_element.value.toLowerCase()) ?  `<tr>
                                <td><input type="checkbox"></td>
                                <td><a href="index.php?manage=server&Name=${server.server.Name}">${server.server.Name}</a></td>
                                <td>${server.server.DisplayName}</td>
                                <td class="state-${server.state}">${server.state}</td>
                                <td>${server.server.Port}</td>
                                <td>${server.server.Room === "38" ? "Custom" : server.server.Room === "28" ? "Casual" : server.server.Room === "33" ? "Standard" : "None"}</td>
                                <td>${server.server.MaxPlayers}</td>
                                <td>${server.server.Map}</td>
                                <td>${server.server.GameType}</td>
                                <td>${server.server.ForceCharacter}</td>
                            </tr>` : "";
            })

            if(content === ""){
                content = `<tr>
                            <td colspan="10">No servers found</td>
                           </tr>
                `;
            }
            servers_table_element.children[1].innerHTML = content;
        })
    }else{
        console.error("Error : " + req.status);
    }
}
async function init_list_addons() {
    let content = "";

    const list_addons_element = document.getElementById("list-addons")

    let req = await fetch(host_url + "/index.php",{
        method:"POST",
        body: new URLSearchParams({manage:"API",action:"list_addons"})
    });

    if(req.ok){

        let res = req.json();

        res.then((data) => {
            data.map((addon) => {
                if(addon.name != null){
                    content += addon.name.toLowerCase().includes(addon_filter_element.value.toLowerCase()) ?  `<div class="card card_addon">
                                <div class="card-body d-flex flex-column gap-2">
                                    <div class="d-flex flex-row gap-2">
                                        <div class="addon_picture">
                                            <img src="app/addons/icons/${addon.icon}" alt="icon" class="w-100"/>
                                        </div>
                                        <div class="addon-info d-flex flex-column justify-content-between">
                                            <span class="w-100"><b>${addon.name}</b></span>
                                            <span class="w-100">size : ${addon.size} MB</span>
                                        </div>
                                    </div>
                                    <div class="addon-description">
                                        ${addon.description}
                                    </div>
                                </div>
                                
                                <div class="card-footer d-flex justify-content-between">
                                    <button class="btn btn-primary" onclick="resume_addon('${addon.name}')">Check</button>
                                    <button class="btn btn-red" onclick="delete_addon('${addon.name}')">Remove</button>
                                </div>
                            </div>` : "";
                }
            })

            list_addons_element.innerHTML = content;
        })

    }else{
        console.error("Error : " + req.status);
    }
}

function get_selected_servers(){
    let servers = [];

    for(let i = 0; i < servers_table_element.children[1].childElementCount; i++ ){
        if(servers_table_element.children[1].children[i].children[0].children[0].checked === true){
            servers.push(servers_table_element.children[1].children[i].children[1].innerText);
        }
    }

    return servers;
}

(async () => {
    await init_list_servers();
    await init_list_addons();
    await init_gametype_selector();
    init_default_forcecharacter_selector("config-server-forcecharacter");
    init_rooms_selector("config-server-room", '');
})();

