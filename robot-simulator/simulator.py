from flask import Flask, request, jsonify

app = Flask(__name__)

robot = {
    "status": "idle",
    "x": 0,
    "y": 0,
    "yaw": 0
}

@app.get("/status")
def status():
    return jsonify(robot)

@app.post("/move")
def move():
    data = request.json
    robot.update({
        "status": "moving",
        "x": data["x"],
        "y": data["y"],
        "yaw": data["yaw"]
    })
    return jsonify(robot)

@app.post("/stop")
def stop():
    robot["status"] = "stopped"
    return jsonify(robot)

@app.post("/reset")
def reset():
    robot.update({"status": "idle", "x": 0, "y": 0, "yaw": 0})
    return jsonify(robot)

if __name__ == "__main__":
    app.run(port=9000)