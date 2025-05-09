from fastapi import FastAPI, HTTPException
from .models import Item, ItemCreate
from .database import database
from bson import ObjectId
from datetime import datetime

app = FastAPI(title="FastAPI MongoDB API")

@app.get("/")
async def read_root():
    return {"message": "Welcome to FastAPI MongoDB API"}

@app.post("/items/", response_model=Item)
async def create_item(item: ItemCreate):
    item_dict = item.model_dump()
    item_dict["created_at"] = datetime.utcnow()
    
    result = await database.items.insert_one(item_dict)
    created_item = await database.items.find_one({"_id": result.inserted_id})
    
    return {
        **created_item,
        "id": str(created_item["_id"])
    }

@app.get("/items/", response_model=list[Item])
async def read_items():
    items = []
    async for item in database.items.find():
        items.append({
            **item,
            "id": str(item["_id"])
        })
    return items

@app.get("/items/{item_id}", response_model=Item)
async def read_item(item_id: str):
    try:
        item = await database.items.find_one({"_id": ObjectId(item_id)})
        if item is None:
            raise HTTPException(status_code=404, detail="Item not found")
        return {
            **item,
            "id": str(item["_id"])
        }
    except:
        raise HTTPException(status_code=404, detail="Item not found")

@app.delete("/items/{item_id}")
async def delete_item(item_id: str):
    try:
        result = await database.items.delete_one({"_id": ObjectId(item_id)})
        if result.deleted_count == 0:
            raise HTTPException(status_code=404, detail="Item not found")
        return {"message": "Item deleted successfully"}
    except:
        raise HTTPException(status_code=404, detail="Item not found")
