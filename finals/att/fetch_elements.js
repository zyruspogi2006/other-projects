const fs = require('fs');
const cheerio = require('cheerio');

// Read the HTML file
const html = fs.readFileSync('diluc.html', 'utf8');

// Load HTML into cheerio
const $ = cheerio.load(html);

// Fetch headers
const headers = [];
$('h1, h2, h3, h4, h5, h6').each((i, elem) => {
  headers.push({
    tag: $(elem).prop('tagName'),
    text: $(elem).text().trim()
  });
});

// Fetch div classes
const divClasses = [];
$('div').each((i, elem) => {
  const classes = $(elem).attr('class');
  if (classes) {
    divClasses.push({
      classes: classes.split(' ').filter(c => c)
    });
  }
});

// Fetch sections
const sections = [];
$('section').each((i, elem) => {
  sections.push({
    content: $(elem).html().trim()
  });
});

// Create JSON object
const data = {
  headers,
  divClasses,
  sections
};

// Write to JSON file
fs.writeFileSync('elements.json', JSON.stringify(data, null, 2));

console.log('Elements fetched and saved to elements.json');