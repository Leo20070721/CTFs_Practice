FROM ubuntu:latest

RUN apt-get update && apt-get install -y curl cron

COPY cron.sh /cron.sh

RUN chmod +x /cron.sh

CMD ["/cron.sh"]