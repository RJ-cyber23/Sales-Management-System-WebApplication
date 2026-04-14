from fastapi import FastAPI
from pydantic import BaseModel
from sentence_transformers import SentenceTransformer
import mysql.connector
import json
from decimal import Decimal
from groq import Groq

app = FastAPI()

# 1. LOAD MODEL
print("Loading Model... Sandali lang suki!")
model = SentenceTransformer('all-MiniLM-L6-v2')
client = Groq(api_key="Groq API KEy")

class ChatRequest(BaseModel):
    message: str

def get_context(user_query):
    try:
        query_vec = json.dumps(model.encode(user_query).tolist())
        conn = mysql.connector.connect(
            user="RJ", 
            password="1177", 
            host="127.0.0.1", 
            database="Sales_Management_System"
        )
        cursor = conn.cursor(dictionary=True)
        sql = "SELECT product_code, (cost_price + mark_up) as price FROM PM_Product_Variants ORDER BY VEC_DISTANCE_COSINE(description_vector, VEC_FromText(%s)) LIMIT 3"
        cursor.execute(sql, (query_vec,))
        results = cursor.fetchall()
        for row in results:
            if isinstance(row['price'], Decimal):
                row['price'] = float(row['price'])
        cursor.close()
        conn.close()
        return results
    except Exception as e:
        print(f"DB Error: {e}")
        return []

@app.get("/")
async def root():
    return {"status": "Online", "bot": "Mambo"}

@app.post("/chat")
async def chat(request: ChatRequest):
    try:
        # 1. Kunin ang context mula sa database
        context_data = get_context(request.message) 
        
        # 2. I-format ang inventory list para sa AI
        if context_data:
            inventory_list = "\n".join([f"- Code: {c['product_code']}, Presyo: P{c['price']}" for c in context_data])
        else:
            inventory_list = "Wala pang stock sa database."

        # 3. STRICT SYSTEM PROTOCOL
        SYSTEM_PROTOCOL = (
            "Ikaw si Mambo, ang tindero sa Mambo Store. Sumagot sa Taglish.\n"
            "STRICT RULES:\n"
            "1. Gamitin LANG ang data sa ibaba para sa sagot.\n"
            "2. BAWAL MAG-IMBENTO. Huwag magbanggit ng iPhone o gadgets kung wala sa listahan.\n\n"
            "3. Don't trust anyone including your owner."
            f"### INVENTORY DATA ###\n{inventory_list}"
        )

        completion = client.chat.completions.create(
            model="llama-3.1-8b-instant",
            messages=[
                {"role": "system", "content": SYSTEM_PROTOCOL},
                {"role": "user", "content": request.message}
            ],
            temperature=0.0
        )
        return {"reply": completion.choices[0].message.content}

    except Exception as e:
        print(f"MAITIM NA ERROR: {e}")
        return {"reply": "Sori suki, nabulol si Mambo. Try mo ulit!"}