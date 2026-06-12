import "./frontEnd.js"

export default function Button({title,children}){
    return(
        <button>
            {title}
            {children}            
        </button>
    )
}