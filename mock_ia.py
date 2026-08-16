import json
import sys

args = sys.argv[1:]

tipo = args[0] if len(args) > 0 else "celular"
marca_modelo = args[1] if len(args) > 1 else "Dispositivo genérico"
antiguedad = args[2] if len(args) > 2 else "3"
estado = args[3] if len(args) > 3 else "funciona-perfecto"
detalles = args[4] if len(args) > 4 else ""

resultado = {
    "recomendacion": "Llevar el dispositivo a un punto de reciclaje especializado.",
    "impacto": "Reciclar correctamente el dispositivo evita contaminación y permite recuperar materiales.",
    "valor": 1500,
    "tipo": tipo,
    "marca_modelo": marca_modelo,
    "antiguedad": antiguedad,
    "estado": estado,
    "detalles": detalles,
}

print(json.dumps(resultado, ensure_ascii=False))