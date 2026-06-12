import { useState } from 'react';

export function State1(){
 const [formInfo,setFormInfo] = useState({
    nom:'',
    prenom:'',
    age:'',
    isStudent:false,
    anne_scholaire:'',
    ville:'',
  })
  function handler(e){
    const {name,value,checked,type} = e.target;
    setFormInfo({...formInfo,
      [name]:type==='checkbox'?checked:value
    })
  }
  return (
    <>
      <div>
        <label>Nom</label>
        <input type='text' name='nom' onChange={handler} /><br/>
        <label>Prénom</label>
        <input type='text' name='prenom' onChange={handler} /><br/>
        <label>Age</label>
        <input type='number' name='age' onChange={handler} /><br/>
        <label>are you student</label>
        <input type='checkbox' name='isStudent' onClick={handler} /><br/>
        <label>anne scholaire:</label><br/>
        <input type='radio' name='anne_scholaire' onClick={handler} value='1ere anne scholair'/>
        <label>1ere anne scholaire</label>
        <input type='radio' name='anne_scholaire' onClick={handler} value='2eme anne scholaire'/>
        <label>2eme anne scholaire</label><br/>
        <label>Ville</label>
        <select name='ville' onChange={handler} >
          <option value=''>----</option>
          <option value='Rabat'>Rabat</option>
          <option value='Salé'>Salé</option>
          <option value='Kénitra'>Kénitra</option>
        </select><br/>
      </div>
      <div>
        <table width={'50%'} border={2} style={{borderCollapse:'collapse'}} >
          <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Age</th>
            <th>Etudiant</th>
            <th>anne scholaire</th>
            <th>Ville</th>
          </tr>
          <tr>
            <td>{formInfo.nom===''?"None":formInfo.nom}</td>
            <td>{formInfo.prenom===''?"None":formInfo.prenom}</td>
            <td>{formInfo.age===''?"None":formInfo.age}</td>
            <td>{formInfo.isStudent===false?"Non":"Oui"}</td>
            <td>{formInfo.anne_scholaire===''?"None":formInfo.anne_scholaire}</td>
            <td>{formInfo.ville===''?"None":formInfo.ville}</td>
          </tr>
        </table>
      </div>
    </>
  );
}