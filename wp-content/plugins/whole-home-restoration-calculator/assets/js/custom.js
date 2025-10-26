// This page has created by Dibya Sundar Khanra (Full Stack Developer)

let home_size =document.querySelector("#home_size");
let quality_level =document.querySelector("#quality_level");
let kitchen =document.querySelector("#kitchen");
let bathroom =document.querySelector("#bathroom");
let bedroom_remodeling =document.querySelector("#bedroom_remodeling");
let front_room =document.querySelector("#front_room");
let family_room =document.querySelector("#family_room");
let office_remodeling =document.querySelector("#office_remodeling");
let basement_remodeling =document.querySelector("#basement_remodeling");

let email_to_me =document.querySelector("#email_to_me");
let lowerPrice =document.querySelector("#lowerPrice");
let upperPrice =document.querySelector("#upperPrice");
let percentage = parseInt(15);



//edit section
let editModal=document.querySelector("#editModal");



home_size.onchange =(e)=>{
    let home_size_value= e.target.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

quality_level.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = e.target.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

kitchen.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =e.target.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

bathroom.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= e.target.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

bedroom_remodeling.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= e.target.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

front_room.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = e.target.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

family_room.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = e.target.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

office_remodeling.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =e.target.value;
    let basement_remodeling_value =basement_remodeling.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}

basement_remodeling.onchange =(e)=>{
    let home_size_value= home_size.value;
    let quality_level_value = quality_level.value;
    let kitchen_value =kitchen.value;
    let bathroom_value= bathroom.value;
    let bedroom_remodeling_value= bedroom_remodeling.value;
    let front_room_value = front_room.value;
    let family_room_value = family_room.value;
    let office_remodeling_value =office_remodeling.value;
    let basement_remodeling_value =e.target.value;

    getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value);
}


function getTotalAmount(home_size_value,quality_level_value,kitchen_value,bathroom_value,bedroom_remodeling_value,front_room_value,family_room_value,office_remodeling_value,basement_remodeling_value) {

    let totalAmount= parseInt(home_size_value)+parseInt(quality_level_value)+parseInt(kitchen_value)+parseInt(bathroom_value)+parseInt(bedroom_remodeling_value)+parseInt(front_room_value)+parseInt(family_room_value)+parseInt(office_remodeling_value)+parseInt(basement_remodeling_value);

    let percentAmount = parseInt((totalAmount*percentage)/100);
    let lowerAmount = Math.round(totalAmount - percentAmount);
    let upperAmount = Math.round(totalAmount + percentAmount);

    lowerPrice.innerText = lowerAmount.toLocaleString('en-US');
    upperPrice.innerText = upperAmount.toLocaleString('en-US');
}

email_to_me.onclick=()=>{
    let home_size_text = home_size.options[home_size.selectedIndex].text;
    let quality_level_text = quality_level.options[quality_level.selectedIndex].text;
    let kitchen_text = kitchen.options[kitchen.selectedIndex].text;
    let bathroom_text = bathroom.options[bathroom.selectedIndex].text;
    let bedroom_remodeling_text = bedroom_remodeling.options[bedroom_remodeling.selectedIndex].text;
    let front_room_text = front_room.options[front_room.selectedIndex].text;
    let family_room_text = family_room.options[family_room.selectedIndex].text;
    let office_remodeling_text = office_remodeling.options[office_remodeling.selectedIndex].text;
    let basement_remodeling_text = basement_remodeling.options[basement_remodeling.selectedIndex].text;

    let loweramount_text =lowerPrice.innerText;
    let upperamount_text =upperPrice.innerText;

    
    document.getElementById("home_size_text").value = home_size_text;
    document.getElementById("quality_level_text").value = quality_level_text;
    document.getElementById("kitchen_text").value = kitchen_text;
    document.getElementById("bathroom_text").value = bathroom_text;
    document.getElementById("bedroom_remodeling_text").value = bedroom_remodeling_text;
    document.getElementById("front_room_text").value = front_room_text;
    document.getElementById("family_room_text").value = family_room_text;
    document.getElementById("office_remodeling_text").value = office_remodeling_text;
    document.getElementById("basement_remodeling_text").value = basement_remodeling_text;

    document.getElementById("loweramount_text").value = loweramount_text;
    document.getElementById("upperamount_text").value = upperamount_text;
    
}





// crud section 



function home_size_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');

    

    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Home Size";
    document.getElementById("tableName").value ="home_size";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function quality_level_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');

    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Remodelling Quality Level";
    document.getElementById("tableName").value ="quality_level";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}


function kitchen_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen";
    document.getElementById("tableName").value ="kitchen";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function bathroom_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Bathroom";
    document.getElementById("tableName").value ="bathroom";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function bedroom_remodeling_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Bedroom Remodeling";
    document.getElementById("tableName").value ="bedroom_remodeling";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function front_room_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Front Room";
    document.getElementById("tableName").value ="front_room";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function family_room_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Family Room";
    document.getElementById("tableName").value ="family_room";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function office_remodeling_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Office Remodeling";
    document.getElementById("tableName").value ="office_remodeling";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function basement_remodeling_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Basement Remodeling";
    document.getElementById("tableName").value ="basement_remodeling";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}


function edit_modal_close_btn(){
    editModal.style.display ="none";
}