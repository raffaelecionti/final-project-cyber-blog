

URL="http://cyber.blog:8000/articles/search?query=test"
TOTAL=300

echo "Lancio $TOTAL richieste su $URL"
echo "Inizio: $(date +%T)"

start=$(date +%s)

for i in $(seq 1 $TOTAL); do
  code=$(curl -s -o /dev/null -w "%{http_code}" "$URL")
  echo -n "$code "
done

end=$(date +%s)

echo ""
echo "Fine: $(date +%T)"
echo "Durata totale: $((end - start)) secondi"