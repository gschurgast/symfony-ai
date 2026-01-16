import os
from contextlib import asynccontextmanager

from dotenv import load_dotenv
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel

from crew import ExampleCrew

load_dotenv()


@asynccontextmanager
async def lifespan(app: FastAPI):
    print("CrewAI service starting...")
    yield
    print("CrewAI service shutting down...")


app = FastAPI(
    title="CrewAI Service",
    description="AI Agent service powered by CrewAI",
    version="1.0.0",
    lifespan=lifespan,
)


class TaskRequest(BaseModel):
    topic: str


class TaskResponse(BaseModel):
    result: str


@app.get("/health")
async def health_check():
    return {"status": "healthy", "service": "crewai"}


@app.post("/run", response_model=TaskResponse)
async def run_crew(request: TaskRequest):
    try:
        crew = ExampleCrew()
        result = crew.run(topic=request.topic)
        return TaskResponse(result=str(result))
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


if __name__ == "__main__":
    import uvicorn

    uvicorn.run(app, host="0.0.0.0", port=8000)
