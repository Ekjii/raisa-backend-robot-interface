const express = require('express');
const app = express();
app.use(express.json());

// Simulasi status robot
let robotState = {
  battery: 88,
  state: "idle",
  pose: { x: 1.2, y: 5.4, yaw: 0.1 }
};

// Endpoint: ambil status robot
app.get('/api/robot/status', (req, res) => {
  res.json(robotState);
});

// Endpoint: robot diminta bergerak
app.post('/api/navigation/move', (req, res) => {
  const { x, y, yaw } = req.body;

  robotState.state = "moving";
  robotState.pose = { x, y, yaw };

  console.log("Robot got MOVE command:", robotState);

  res.json({ ok: true, moving_to: robotState.pose });
});

app.listen(9000, () => {
  console.log("Robot Simulator running at http://127.0.0.1:9000");
});
