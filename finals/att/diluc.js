// 1. Fetch the Headers
const headerData = {
  mainTitle: document.querySelector('header h1').innerText,
  subTitle: document.querySelector('header p').innerText
};

// 2. Fetch specific Div Classes (Container and Weapons)
const divClasses = Array.from(document.querySelectorAll('div[class]'))
  .map(div => div.className);

// 3. Fetch Section Content
const sections = Array.from(document.querySelectorAll('section')).map(section => {
  return {
    title: section.querySelector('h2') ? section.querySelector('h2').innerText : null,
    // Collects all paragraph text within the section
    content: Array.from(section.querySelectorAll('p')).map(p => p.innerText)
  };
});

// Combine into a single object
const result = {
  headers: headerData,
  divClasses: divClasses,
  sections: sections
};

// Convert to JSON string
const jsonOutput = JSON.stringify(result, null, 2);

// Output to console
console.log(jsonOutput);