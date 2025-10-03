
# Build image to publish
```
docker build -t docker.hosting.grip.nl/grip-gereserveerd:latest .
```
# Build and push built image
```
docker build -t docker.hosting.grip.nl/grip-gereserveerd:latest . && docker image push docker.hosting.grip.nl/grip-gereserveerd:latest
```
