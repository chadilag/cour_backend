import { useState } from "react";

export function State2(){
    const [devices,setDevices] = useState(
        ['samsung','windows','nokia','motorola']
    )
    const [deviceI,setDevice] = useState('')
    return(
        <>
            <ul>
                {devices.map(device=>(
                    <li>{device}</li>
            ))}
            </ul>
            <input type="text" placeholder="enter a device" onChange={(event)=>setDevice(event.target.value)}  />
            <button onClick={(e)=>setDevices([...devices,deviceI])}>Add</button>
        </>
    )
}