from flask import Flask, request, redirect
import mysql.connector

app = Flask(__name__)

# Conexión a MySQL
conexion = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="sismen.2"
)

@app.route('/registrar', methods=['POST'])
def registrar_paciente():
    nombre = request.form['nombre']
    ap_pat = request.form['ap_pat']
    ap_mat = request.form['ap_mat']
    f_naci = request.form['f_naci']
    edad = request.form['edad']
    sexo = request.form['sexo']
    telefono = request.form['telefono']
    alergias = request.form.get('alergias', '')  # Por defecto vacío
    tip_san = request.form['tip_san']

    cursor = conexion.cursor()
    sql = """
        INSERT INTO paciente 
        (nombre, ap_pat, ap_mat, f_naci, edad, sexo, telefono, alergias, tip_san) 
        VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)
    """
    valores = (nombre, ap_pat, ap_mat, f_naci, edad, sexo, telefono, alergias, tip_san)

    try:
        cursor.execute(sql, valores)
        conexion.commit()
        return redirect("/FormularioP?exito=1")
    except Exception as e:
        return f"❌ Error al registrar: {str(e)}"
    finally:
        cursor.close()

if __name__ == '__main__':
    app.run(debug=True)
