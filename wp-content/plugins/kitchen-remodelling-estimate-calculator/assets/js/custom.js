// This page has created by Dibya Sundar Khanra (Full Stack Developer)

let kitchen_size =document.querySelector("#kitchen_size");
let kitchen_remodelling =document.querySelector("#kitchen_remodelling");
let kitchen_cabinet =document.querySelector("#kitchen_cabinet");
let kitchen_appliance =document.querySelector("#kitchen_appliance");
let kitchen_countertop =document.querySelector("#kitchen_countertop");
let kitchen_backsplash_material =document.querySelector("#kitchen_backsplash_material");
let kitchen_plumbing =document.querySelector("#kitchen_plumbing");
let kitchen_electrical =document.querySelector("#kitchen_electrical");

let email_to_me =document.querySelector("#email_to_me");
let lowerPrice =document.querySelector("#lowerPrice");
let upperPrice =document.querySelector("#upperPrice");
let percentage = parseInt(15);



//edit section
let editModal=document.querySelector("#editModal");



kitchen_size.onchange =(e)=>{
    let kitchen_size_value= e.target.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value =kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_remodelling.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = e.target.value;
    let kitchen_cabinet_value =kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_cabinet.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value =e.target.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_appliance.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value = kitchen_cabinet.value;
    let kitchen_appliance_value= e.target.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_countertop.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value = kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= e.target.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_backsplash_material.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value = kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = e.target.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_plumbing.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value = kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = e.target.value;
    let kitchen_electrical_value = kitchen_electrical.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}

kitchen_electrical.onchange =(e)=>{
    let kitchen_size_value= kitchen_size.value;
    let kitchen_remodelling_value = kitchen_remodelling.value;
    let kitchen_cabinet_value = kitchen_cabinet.value;
    let kitchen_appliance_value= kitchen_appliance.value;
    let kitchen_countertop_value= kitchen_countertop.value;
    let kitchen_backsplash_material_value = kitchen_backsplash_material.value;
    let kitchen_plumbing_value = kitchen_plumbing.value;
    let kitchen_electrical_value = e.target.value;

    getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value);
}


function getTotalAmount(kitchen_size_value,kitchen_remodelling_value,kitchen_cabinet_value,kitchen_appliance_value,kitchen_countertop_value,kitchen_backsplash_material_value,kitchen_plumbing_value,kitchen_electrical_value) {

    let totalAmount= parseInt(kitchen_size_value)+parseInt(kitchen_remodelling_value)+parseInt(kitchen_cabinet_value)+parseInt(kitchen_appliance_value)+parseInt(kitchen_countertop_value)+parseInt(kitchen_backsplash_material_value)+parseInt(kitchen_plumbing_value)+parseInt(kitchen_electrical_value);

    let percentAmount = parseInt((totalAmount*percentage)/100);
    let lowerAmount = Math.round(totalAmount - percentAmount);
    let upperAmount = Math.round(totalAmount + percentAmount);

    lowerPrice.innerText = lowerAmount.toLocaleString('en-US');
    upperPrice.innerText = upperAmount.toLocaleString('en-US');
}

email_to_me.onclick=()=>{
    let kitchen_size_text = kitchen_size.options[kitchen_size.selectedIndex].text;
    let kitchen_remodelling_text = kitchen_remodelling.options[kitchen_remodelling.selectedIndex].text;
    let kitchen_cabinet_text = kitchen_cabinet.options[kitchen_cabinet.selectedIndex].text;
    let kitchen_appliance_text = kitchen_appliance.options[kitchen_appliance.selectedIndex].text;
    let kitchen_countertop_text = kitchen_countertop.options[kitchen_countertop.selectedIndex].text;
    let kitchen_backsplash_material_text = kitchen_backsplash_material.options[kitchen_backsplash_material.selectedIndex].text;
    let kitchen_plumbing_text = kitchen_plumbing.options[kitchen_plumbing.selectedIndex].text;
    let kitchen_electrical_text = kitchen_electrical.options[kitchen_electrical.selectedIndex].text;

    let loweramount_text =lowerPrice.innerText;
    let upperamount_text =upperPrice.innerText;

    
    // console.log(loweramount_text,upperamount_text,garage_size_text,garage_plumbing_text,garage_electrical_text,garage_roofing_materials_text,garage_structure_type_text,garage_siding_material_text,);
    
    document.getElementById("kitchen_size_text").value = kitchen_size_text;
    document.getElementById("kitchen_remodelling_text").value = kitchen_remodelling_text;
    document.getElementById("kitchen_cabinet_text").value = kitchen_cabinet_text;
    document.getElementById("kitchen_appliance_text").value = kitchen_appliance_text;
    document.getElementById("kitchen_countertop_text").value = kitchen_countertop_text;
    document.getElementById("kitchen_backsplash_material_text").value = kitchen_backsplash_material_text;
    document.getElementById("kitchen_plumbing_text").value = kitchen_plumbing_text;
    document.getElementById("kitchen_electrical_text").value = kitchen_electrical_text;
    document.getElementById("loweramount_text").value = loweramount_text;
    document.getElementById("upperamount_text").value = upperamount_text;
    
}





// crud section 



function kitchen_size_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');

    

    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Size";
    document.getElementById("tableName").value ="kitchen_size";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_remodelling_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');

    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Remodelling";
    document.getElementById("tableName").value ="kitchen_remodelling";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}


function kitchen_cabinet_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Cabinet";
    document.getElementById("tableName").value ="kitchen_cabinet";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_appliance_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Appliance";
    document.getElementById("tableName").value ="kitchen_appliance";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_countertop_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Countertop";
    document.getElementById("tableName").value ="kitchen_countertop";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_backsplash_material_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Backsplash Material";
    document.getElementById("tableName").value ="kitchen_backsplash_material";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_plumbing_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Plumbing";
    document.getElementById("tableName").value ="kitchen_plumbing";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}

function kitchen_electrical_edit_btn(button){

    // console.log(id, title, amount);
    const id = button.getAttribute('data-id');
    let rawTitle = button.getAttribute('data-title');
    let title = rawTitle.replace(/\\/g, ''); // remove all backslashes
    const amount = button.getAttribute('data-amount');
    editModal.style.display ="block";

    document.getElementById("heading").innerText ="Edit Kitchen Electrical";
    document.getElementById("tableName").value ="kitchen_electrical";
    document.getElementById("edit_id").value =id;
    document.getElementById("edit_title").value =title;
    document.getElementById("edit_amount").value =amount;
}




function edit_modal_close_btn(){
    editModal.style.display ="none";
}