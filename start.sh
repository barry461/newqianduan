#!/bin/bash
# 91jav 项目启动脚本
# 用法: ./start.sh 或 bash start.sh

PORT=8004
DIR="$(cd "$(dirname "$0")" && pwd)"
cd "$DIR"

# 结束占用端口的进程
OLD_PID=$(lsof -t -i:$PORT 2>/dev/null)
if [ -n "$OLD_PID" ]; then
  echo "Stopping existing process (PID: $OLD_PID)..."
  kill $OLD_PID 2>/dev/null
  sleep 2
fi

# 绑定 0.0.0.0 以支持多种访问方式 (localhost/127.0.0.1/其他 host)
echo "Starting 91jav on http://0.0.0.0:$PORT ..."
php -S 0.0.0.0:$PORT -t public public/router.php
