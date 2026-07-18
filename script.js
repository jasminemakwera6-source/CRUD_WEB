function rechercher()
{
    let input= document.getElementById("recherche");
    let filtre= input.value.toUpperCase();
    let table= document.getElementById("tableau");
    let tr= table.getElementByTagName("tr");

    for(let i=1 ;i<tr.length;i++)
        {
            let td=tr[i].getElementByTagName("td")[1];

            if (td)
                {
                    let txt= td.textContent|| td.inneText;
                    tr[i].style.display= txt.toUpperCase().indexOf(filtre)>-1
                    ?""
                    :"none";
                }
        }  
}