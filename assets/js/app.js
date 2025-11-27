// WordPress ka React wrapper
const { createElement, useState } = wp.element;

function Counter() {
  const [count, setCount] = useState(0);

  return createElement(
    "div",
    { className: "p-4 bg-blue-50 border border-blue-200 rounded text-center" },
    createElement(
      "h3",
      { className: "text-lg font-semibold mb-2" },
      "React + Tailwind Counter"
    ),
    createElement(
      "p",
      { className: "mb-4 text-gray-700" },
      `Current value: ${count}`
    ),
    createElement(
      "button",
      {
        className: "px-3 py-1 mr-2 bg-blue-600 text-white rounded",
        onClick: () => setCount(count + 1),
      },
      "+1"
    ),
    createElement(
      "button",
      {
        className: "px-3 py-1 bg-gray-200 text-gray-800 rounded",
        onClick: () => setCount(0),
      },
      "Reset"
    )
  );
}

document.addEventListener("DOMContentLoaded", () => {
  const root = document.getElementById("react-root");
  if (root) {
    // React component ko mount karo
    wp.element.render(createElement(Counter), root);
  }
});
